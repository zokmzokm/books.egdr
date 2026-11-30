import assert from 'node:assert/strict';
import {randomUUID} from 'node:crypto';
const base = process.env.TEST_LIBRARY_URL ?? 'http://127.0.0.1:8080';
function browser() {
  const cookies=new Map();
  let csrf;
  return async function visit(path,fields) {
    const res=await fetch(new URL(path,base),{
      method:fields?'POST':'GET',redirect:'manual',
      headers:{Cookie:[...cookies].map(([k,v])=>k+'='+v).join('; ')},
      body:fields?new URLSearchParams({...fields,_token:csrf}):undefined,
    });
    for(const item of res.headers.getSetCookie()){
      const pair=item.split(';')[0];const pos=pair.indexOf('=');
      cookies.set(pair.slice(0,pos),pair.slice(pos+1));
    }
    const html=await res.text();
    csrf=html.match(/name="_token" value="([^"]+)"/)?.[1]??csrf;
    assert.ok(res.status<500,path+' returned '+res.status);
    return {html,status:res.status,to:res.headers.get('location'),cache:res.headers.get('cache-control')};
  };
}
const buyer=browser(), other=browser(), slug='balcony-garden';
const credentials={name:'قارئ اختبار',email:randomUUID()+'@example.test',password:'example-test-only'};
async function signup(client,data){
  await client('/register');
  const result=await client('/register',{...data,password_confirmation:data.password,book:slug});
  assert.equal(result.to,base+'/books/'+slug);
  await client(result.to);
}
await signup(buyer,credentials);
await signup(other,{...credentials,email:randomUUID()+'@example.test'});
assert.equal((await buyer('/read/'+slug+'/1')).status,403);
for(let i=0;i<2;i++)assert.equal((await buyer('/books/'+slug+'/checkout',{})).to,base+'/library');
assert.equal((await buyer('/library')).html.match(/class="shelf"/g).length,1);
assert.equal((await buyer('/books/'+slug+'/open',{})).to,base+'/read/'+slug+'/1');
const page=(await buyer('/read/'+slug+'/2'));
assert.ok(page.html.includes('التربة'));assert.ok(page.cache.includes('no-store'));
for(const word of ['التُّرْبَة','السقاية']) {
  const results=await buyer('/read/'+slug+'/search?q='+encodeURIComponent(word));
  assert.ok(results.html.includes('/read/'+slug+'/2'));
}
assert.ok((await buyer('/read/'+slug+'/search?q=xyz')).html.includes('لا توجد صفحات'));
assert.equal((await buyer('/read/blue-door/1')).status,403);
assert.equal((await other('/read/'+slug+'/search?q=a')).status,403);
assert.equal((await other('/read/'+slug+'/2')).status,403);
await buyer('/logout',{});
await buyer('/login');
await buyer('/login',credentials);
await buyer('/library');
assert.equal((await buyer('/books/'+slug+'/open',{})).to,base+'/read/'+slug+'/2');
console.log('PASS: selection, two accounts, duplicate purchase, permanent library, search by topic and normalized Arabic, protected results and page resume');

