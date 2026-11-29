import { createHash, randomBytes, randomUUID, scryptSync, timingSafeEqual } from 'node:crypto';
import { mkdirSync } from 'node:fs';
import { createServer } from 'node:http';
import { dirname } from 'node:path';
import { DatabaseSync } from 'node:sqlite';
import { fileURLToPath } from 'node:url';
import { book, pages } from './demo-book.mjs';

const hour = 60 * 60 * 1000;
const hash = (value) => createHash('sha256').update(value).digest('hex');
const newToken = () => randomBytes(32).toString('base64url');

class ApiError extends Error {
  constructor(status, code) {
    super(code);
    this.status = status;
  }
}

function send(response, status, data) {
  response.writeHead(status, {
    'Content-Type': 'application/json; charset=utf-8',
    'Cache-Control': 'no-store',
    'X-Content-Type-Options': 'nosniff',
  });
  response.end(JSON.stringify(data));
}

async function credentials(request) {
  const chunks = [];
  let length = 0;
  for await (const chunk of request.iterator({ destroyOnReturn: false })) {
    length += chunk.length;
    if (length > 4096) throw new ApiError(413, 'body_too_large');
    chunks.push(chunk);
  }
  let data;
  try {
    data = JSON.parse(Buffer.concat(chunks).toString('utf8'));
  } catch {
    throw new ApiError(400, 'invalid_json');
  }
  const email = typeof data?.email === 'string' ? data.email.trim().toLowerCase() : '';
  const password = data?.password;
  if (email.length > 254 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)
    || typeof password !== 'string' || password.length < 8 || password.length > 128) {
    throw new ApiError(400, 'invalid_credentials_format');
  }
  return { email, password };
}

export function createBookServer({ database = ':memory:', demoPayments = false } = {}) {
  if (database !== ':memory:') mkdirSync(dirname(database), { recursive: true });
  const db = new DatabaseSync(database);
  db.exec(`
    PRAGMA journal_mode = WAL;
    CREATE TABLE IF NOT EXISTS accounts (
      id TEXT PRIMARY KEY, email TEXT UNIQUE NOT NULL, salt TEXT NOT NULL, password_hash TEXT NOT NULL
    );
    CREATE TABLE IF NOT EXISTS logins (
      token_hash TEXT PRIMARY KEY, account_id TEXT NOT NULL REFERENCES accounts(id), expires INTEGER NOT NULL
    );
    CREATE TABLE IF NOT EXISTS purchases (
      account_id TEXT NOT NULL REFERENCES accounts(id), book_id TEXT NOT NULL, reference TEXT NOT NULL UNIQUE,
      PRIMARY KEY (account_id, book_id)
    );
    CREATE TABLE IF NOT EXISTS readers (
      account_id TEXT PRIMARY KEY REFERENCES accounts(id), login_hash TEXT NOT NULL,
      book_id TEXT NOT NULL, token_hash TEXT NOT NULL, expires INTEGER NOT NULL
    );
  `);

  function authenticate(request) {
    const token = /^Bearer ([A-Za-z0-9_-]{43})$/.exec(request.headers.authorization ?? '')?.[1];
    const loginHash = token && hash(token);
    const login = loginHash && db.prepare('SELECT account_id FROM logins WHERE token_hash = ? AND expires > ?')
      .get(loginHash, Date.now());
    if (!login) throw new ApiError(401, 'sign_in_required');
    return { accountId: login.account_id, loginHash };
  }

  function purchaseFor(accountId) {
    return db.prepare('SELECT reference FROM purchases WHERE account_id = ? AND book_id = ?')
      .get(accountId, book.id);
  }

  async function handle(request, response) {
    const { pathname } = new URL(request.url, 'http://localhost');
    const route = `${request.method} ${pathname}`;
    if (route === 'GET /health') return send(response, 200, { ok: true });

    if (route === 'POST /accounts' || route === 'POST /sessions') {
      const { email, password } = await credentials(request);
      let accountId;
      if (route === 'POST /accounts') {
        accountId = randomUUID();
        const salt = randomBytes(16).toString('hex');
        const passwordHash = scryptSync(password, salt, 64).toString('hex');
        const result = db.prepare('INSERT INTO accounts VALUES (?, ?, ?, ?) ON CONFLICT(email) DO NOTHING')
          .run(accountId, email, salt, passwordHash);
        if (!result.changes) throw new ApiError(409, 'account_exists');
      } else {
        const account = db.prepare('SELECT * FROM accounts WHERE email = ?').get(email);
        const candidate = scryptSync(password, account?.salt ?? '0'.repeat(32), 64);
        const expected = Buffer.from(account?.password_hash ?? '0'.repeat(128), 'hex');
        if (!timingSafeEqual(candidate, expected) || !account) throw new ApiError(401, 'invalid_login');
        accountId = account.id;
      }
      const token = newToken();
      db.prepare('INSERT INTO logins VALUES (?, ?, ?)').run(hash(token), accountId, Date.now() + 12 * hour);
      return send(response, route === 'POST /accounts' ? 201 : 200, { token });
    }

    const { accountId, loginHash } = authenticate(request);
    const purchase = purchaseFor(accountId);
    const bookPath = `/books/${book.id}`;
    if (route === 'DELETE /sessions/current') {
      db.exec('BEGIN IMMEDIATE');
      try {
        db.prepare('DELETE FROM readers WHERE account_id = ? AND login_hash = ?').run(accountId, loginHash);
        db.prepare('DELETE FROM logins WHERE token_hash = ?').run(loginHash);
        db.exec('COMMIT');
      } catch (error) {
        db.exec('ROLLBACK');
        throw error;
      }
      return send(response, 200, { ok: true });
    }
    if (route === 'GET /books') {
      return send(response, 200, { ...book, purchased: Boolean(purchase), demoPayments });
    }
    if (route === `POST ${bookPath}/demo-purchase`) {
      if (!demoPayments) throw new ApiError(404, 'not_found');
      db.prepare('INSERT INTO purchases VALUES (?, ?, ?) ON CONFLICT(account_id, book_id) DO NOTHING')
        .run(accountId, book.id, randomBytes(8).toString('hex').toUpperCase());
      return send(response, 200, { reference: purchaseFor(accountId).reference });
    }
    const page = request.method === 'GET' && /^\/books\/blue-door\/pages\/([1-9][0-9]*)$/.exec(pathname);
    if (route !== `POST ${bookPath}/reader` && !page) throw new ApiError(404, 'not_found');
    if (!purchase) throw new ApiError(403, 'purchase_required');
    if (!page) {
      const readerToken = newToken();
      db.prepare(`
        INSERT INTO readers VALUES (?, ?, ?, ?, ?) ON CONFLICT(account_id) DO UPDATE SET
          login_hash=excluded.login_hash, book_id=excluded.book_id,
          token_hash=excluded.token_hash, expires=excluded.expires
      `).run(accountId, loginHash, book.id, hash(readerToken), Date.now() + hour);
      return send(response, 200, { readerToken });
    }
    const readerToken = request.headers['x-reader-token'];
    const reader = typeof readerToken === 'string' && db.prepare(`
      SELECT 1 FROM readers WHERE account_id = ? AND login_hash = ? AND book_id = ?
        AND token_hash = ? AND expires > ?
    `).get(accountId, loginHash, book.id, hash(readerToken), Date.now());
    if (!reader) throw new ApiError(409, 'reader_session_expired');
    const number = Number(page[1]);
    if (number > pages.length) throw new ApiError(404, 'page_not_found');
    return send(response, 200, { number, text: pages[number - 1], watermark: purchase.reference });
  }

  const server = createServer((request, response) => {
    handle(request, response).catch((error) => {
      if (error instanceof ApiError) return send(response, error.status, { error: error.message });
      console.error(error);
      send(response, 500, { error: 'server_error' });
    });
  });
  server.on('close', () => db.close());
  return server;
}

if (process.argv[1] && fileURLToPath(import.meta.url) === process.argv[1]) {
  const server = createBookServer({
    database: fileURLToPath(new URL('./data/books.sqlite', import.meta.url)),
    demoPayments: process.env.BOOKS_DEMO_PAYMENTS === '1',
  });
  const port = Number(process.env.BOOKS_PORT ?? 8787);
  server.listen(port, '127.0.0.1', () => console.log(`Books API at http://127.0.0.1:${server.address().port}`));
}
