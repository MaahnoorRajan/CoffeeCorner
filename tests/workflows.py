"""HTTP acceptance tests against a disposable, freshly seeded MariaDB database."""
import os
import re
import subprocess
import urllib.error
import urllib.parse
import urllib.request
from datetime import date, timedelta
from http.cookiejar import CookieJar
from uuid import uuid4

BASE = os.environ.get('COFFEE_TEST_URL', 'http://127.0.0.1:8000').rstrip('/') + '/'
class Browser:
    def __init__(self):
        self.cookies = CookieJar()
        self.client = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(self.cookies))
        self.csrf = ''

    def visit(self, path, form=None, status=200, contains=None):
        payload = None if form is None else urllib.parse.urlencode({'csrf': self.csrf, **form}).encode()
        try:
            response = self.client.open(BASE + path, data=payload)
        except urllib.error.HTTPError as error:
            response = error
        body = response.read().decode()
        self.path = urllib.parse.urlsplit(response.url).path
        assert response.status == status, (path, response.status, status)
        if contains:
            assert contains in body, (path, contains)
        token = re.search(r'name="csrf" value="([a-f0-9]+)"', body)
        if token:
            self.csrf = token[1]
        return body

def account(role):
    b = Browser()
    email = role + uuid4().hex[:10] + '@example.test'
    creds = {'email':email, 'password':'Test-only-Cafe-2026'}
    b.visit('register.php')
    b.visit('register.php', {**creds, 'name': role, 'email': 'invalid'}, contains='valid email')
    b.visit('register.php', {**creds, 'name': role, 'password': 'short'}, contains='8–72 bytes')
    b.visit('register.php', {**creds, 'name':role}, contains='Account created')
    b.visit('register.php', {**creds, 'name':role}, contains='already registered')
    for invalid in [{}, {**creds, 'email':'missing@example.test'}, {**creds, 'password':'incorrect'}]:
        b.visit('login.php', invalid, contains='Email or password is incorrect')
    old_session = next(c.value for c in b.cookies if c.name == 'PHPSESSID')
    if role == 'staff':
        subprocess.run(['mysql','-h','127.0.0.1','-P',os.environ.get('COFFEE_TEST_DB_PORT','3306'),
                        '-u','coffee_app',os.environ.get('COFFEE_TEST_DB_NAME','coffee_corner'),'-e',
                        f"UPDATE users SET role='staff' WHERE email='{email}'"],check=True)
    b.visit('login.php', creds)
    assert b.path == ('/staff.php' if role == 'staff' else '/activity.php')
    assert next(c.value for c in b.cookies if c.name == 'PHPSESSID') != old_session
    return b

a, b, staff = (account(r) for r in ['Alice','Bob','staff'])
a.visit('staff.php',status=403)
a.visit('logout.php', {'csrf':'wrong'},status=403)
opts = dict(id='1',size='medium',milk='oat',syrup='vanilla',quantity='2')
def preview():
    page = a.visit('review.php',opts,contains='Total: 490 KGS')
    return re.search(r'name="key" value="([a-f0-9]+)"',page)[1]

key = preview()
page = a.visit('place-order.php',{'key':key},contains='Order placed')
order_id = re.search(r'<h3>#(\d+) · Cappuccino',page)[1]
a.visit('place-order.php',{'key':key},contains='already been placed')
assert page.count('<h3>#') == 1
assert a.visit('activity.php').count('<h3>#') == 1
assert 'Cappuccino' not in b.visit('activity.php')
b.visit('activity.php',{'action':'cancel_order','id':order_id},status=409)
for before, after in [('placed','preparing'),('preparing','ready'),('ready','collected')]:
    staff.visit('staff.php',{'from':before,'id':order_id})
    a.visit('activity.php',contains=after.capitalize())
a.visit('activity.php',{'action':'cancel_order','id':order_id},status=409)
# Two medium cups earned 40 tokens. A scheduled small cup brings the balance to 50.
drink_form = a.visit('drink.php?id=1')
slot = re.findall(r'name="pickup_at" value="([^"]+)"', drink_form)[-1]
small = dict(opts, size='small', quantity='1', pickup_at=slot)
a.visit('review.php', dict(small, pickup_at='2001-01-01 09:00:00'), status=422)
def checkout(form, blocks=0):
    review = a.visit('review.php', form)
    key = re.search(r'name="key" value="([a-f0-9]+)"', review)[1]
    return a.visit('place-order.php', {'key':key, 'blocks':str(blocks)})

scheduled = checkout(small)
assert '40</strong> tokens available' in scheduled
scheduled_id = re.search(r'<h3>#(\d+) · Cappuccino', scheduled)[1]
assert '17:00 (Naryn)' in scheduled
for before in ['placed','preparing','ready']:
    staff.visit('staff.php', {'from':before,'id':scheduled_id})
redeemed = checkout(small, 1)
assert '0</strong> tokens available' in redeemed and '175 KGS (50 KGS loyalty discount)' in redeemed
redeemed_id = re.search(r'<h3>#(\d+) · Cappuccino', redeemed)[1]
a.visit('activity.php', {'action':'cancel_order','id':redeemed_id}, contains='50</strong> tokens available')
key=preview()
page=a.visit('place-order.php',{'key':key})
second=re.search(r'<h3>#(\d+) · Cappuccino',page)[1]
a.visit('activity.php',{'action':'cancel_order','id':second},contains='Cancelled')
day=(date.today()+timedelta(days=2)).isoformat()
booking=dict(date=day,hour='09',party='2',table_id='1')
page=a.visit('reserve.php',booking,contains='Table reserved')
rid=re.search(r'<input type="hidden" name="id" value="(\d+)"><button name="action" value="cancel_booking"',page)[1]
b.visit('reserve.php',booking,status=409)
b.visit('activity.php',{'action':'cancel_booking','id':rid},status=409)
b.visit('reserve.php',{**booking,'party':'6'},status=422)
a.visit('activity.php',{'action':'cancel_booking','id':rid})
b.visit('reserve.php',booking,contains='Table reserved')
staff.visit('staff.php?day='+day,contains='Window')
item=dict(name='QA test tea',description='Warm tea',category='Tea',price='90',available='on')
page=staff.visit('manage-menu.php',{**item,'action':'create'})
item_id=re.search(r'QA test tea</h3>.*?href="\?edit=(\d+)"',page,re.S)[1]
staff.visit('manage-menu.php',{**item,'action':'update','id':item_id,'price':'95'})
a.visit('menu.php?q=QA',contains='95 KGS')
staff.visit('manage-menu.php',{'action':'delete','id':item_id})
staff.visit('manage-menu.php',{'action':'delete','id':item_id},status=404)
staff.visit('manage-menu.php',{**item,'action':'update','id':item_id},status=404)
a.visit('menu.php?q=QA',contains='No drinks match')
staff.visit('manage-menu.php',{'action':'delete','id':'1'},status=409)
a.visit('manage-events.php', status=403)
form = dict(title='Coffee tasting', description='Guided tasting', start=day+'T14:00', capacity='1', published='on')
page = staff.visit('manage-events.php', form, contains='Event saved')
eid = re.search(r'name="id" value="(\d+)"',page)[1]
event_path = 'events.php?id='+eid
guest = Browser()
guest.visit(event_path, contains='14:00')
signup = dict(name='Guest One',email='guest@example.test')
guest.visit(event_path, dict(signup,email='invalid'), status=422)
guest.visit(event_path, signup, contains='Your place is reserved')
guest.visit(event_path, signup, status=409, contains='already has a place')
guest.visit(event_path, dict(signup,email='other@example.test'), status=409, contains='full')
staff.visit('manage-events.php?id='+eid,contains='guest@example.test')
del form['published']
staff.visit('manage-events.php', dict(form,id=eid))
guest.visit(event_path,status=404)
a.visit('logout.php',{})
a.visit('activity.php',contains='autocomplete="current-password"')
assert a.path == '/login.php'
print('PASS: registration, sessions, CSRF, ownership, receipt, replay, cancellation, queue, booking collision, capacity, menu CRUD and logout')
# Save freshly rendered pages from authenticated sessions for headless captures.
from pathlib import Path
preview_page = staff.visit('staff.php')
b.visit('drink.php?id=1')
pages = {'staff': preview_page, 'activity': b.visit('activity.php'), 'reserve': b.visit('reserve.php'),
         'review': b.visit('review.php', opts)}
from tempfile import gettempdir
capture = Path(gettempdir()) / 'coffee-corner-pages'
capture.mkdir(exist_ok=True)
for name, html in pages.items():
    html = html.replace('<head>', '<head><base href="http://127.0.0.1:8001/">')
    (capture / (name + '.html')).write_text(html, encoding='utf-8')
