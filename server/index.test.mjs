import assert from 'node:assert/strict';
import { once } from 'node:events';
import { test } from 'node:test';
import { createBookServer } from './index.mjs';

const book = '/books/blue-door';
const page = book + '/pages/1';
const credentials = { email: 'reader@example.test', password: 'demo-password-only' };

async function setup(context, options) {
  const server = createBookServer(options);
  const ready = once(server, 'listening');
  server.listen(0, '127.0.0.1');
  await ready;
  context.after(() => new Promise((resolve, reject) => {
    server.close((error) => error ? reject(error) : resolve());
  }));
  return async (method, path, { login, reader, body } = {}) => {
    const headers = {};
    if (login) headers.Authorization = 'Bearer ' + login;
    if (reader) headers['X-Reader-Token'] = reader;
    if (body) headers['Content-Type'] = 'application/json';
    const response = await fetch('http://127.0.0.1:' + server.address().port + path, {
      method, headers, body: body && JSON.stringify(body),
    });
    return { status: response.status, data: await response.json(), headers: response.headers };
  };
}

test('only the purchasing account and its current reader session can fetch pages', async (context) => {
  const request = await setup(context, { demoPayments: true });
  assert.equal((await request('GET', page)).status, 401);
  const account = await request('POST', '/accounts', { body: credentials });
  assert.equal(account.status, 201);
  const login = account.data.token;
  assert.equal((await request('POST', book + '/reader', { login })).status, 403);
  assert.equal((await request('GET', page, { login })).status, 403);
  assert.equal((await request('POST', '/sessions', {
    body: { ...credentials, password: 'wrong-password' },
  })).status, 401);
  const purchase = await request('POST', book + '/demo-purchase', { login });
  assert.equal(purchase.status, 200);
  assert.deepEqual((await request('POST', book + '/demo-purchase', { login })).data, purchase.data);
  assert.equal((await request('GET', page, { login })).status, 409);
  const firstReader = (await request('POST', book + '/reader', { login })).data.readerToken;
  const firstPage = await request('GET', page, { login, reader: firstReader });
  assert.equal(firstPage.status, 200);
  assert.equal(firstPage.headers.get('cache-control'), 'no-store');
  assert.equal(firstPage.data.watermark, purchase.data.reference);
  assert.equal(firstPage.data.number, 1);
  assert.ok(firstPage.data.text.length > 0);
  const otherLogin = (await request('POST', '/accounts', {
    body: { ...credentials, email: 'other@example.test' },
  })).data.token;
  assert.equal((await request('GET', page, { login: otherLogin, reader: firstReader })).status, 403);
  const secondLogin = (await request('POST', '/sessions', { body: credentials })).data.token;
  const secondReader = (await request('POST', book + '/reader', { login: secondLogin })).data.readerToken;
  assert.equal((await request('GET', page, { login, reader: firstReader })).status, 409);
  assert.equal((await request('GET', page, { login, reader: secondReader })).status, 409);
  assert.equal((await request('GET', page, { login: secondLogin, reader: secondReader })).status, 200);
  assert.equal((await request('GET', book + '/pages/999', { login: secondLogin, reader: secondReader })).status, 404);
  assert.equal((await request('DELETE', '/sessions/current', { login: secondLogin })).status, 200);
  assert.equal((await request('GET', page, { login: secondLogin, reader: secondReader })).status, 401);
});

test('demo payments are disabled by default', async (context) => {
  const request = await setup(context);
  const { data: { token: login } } = await request('POST', '/accounts', { body: credentials });
  assert.equal((await request('GET', '/books', { login })).data.demoPayments, false);
  assert.equal((await request('POST', book + '/demo-purchase', { login })).status, 404);
  assert.equal((await request('POST', book + '/reader', { login })).status, 403);
});
