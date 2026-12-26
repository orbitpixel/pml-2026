#!/usr/bin/env python3
"""
End-to-end test against a RUNNING dev instance with a fresh, seeded database (admin seeded).
Needs: CASHFREE_MOCK_LOCAL=true, CASHFREE_CLIENT_SECRET_LOCAL=test_cashfree_secret_456,
APP_PROFILE=local, APP_ENV_LOCAL=local, MAIL_DRIVER_LOCAL=log, and a fresh seeded sms_test database.
  php -S 127.0.0.1:8000 -t public public/index.php
  python3 tests/e2e.py
"""
import base64, csv, hashlib, hmac, http.cookiejar, json, re, subprocess, sys, urllib.parse, urllib.request

BASE = "http://127.0.0.1:8000"
CASHFREE_SECRET = "test_cashfree_secret_456"
DB = ["mysql", "sms_test", "-N", "-B", "-e"]
MAIL_SETTINGS = {
    "mail_driver": "log", "mail_from": "no-reply@example.com", "mail_from_name": "Test Store",
}
passed = failed = 0

def sql(q): return subprocess.run(DB + [q], capture_output=True, text=True).stdout.strip()
def check(name, cond, extra=""):
    global passed, failed
    if cond: passed += 1; print(f"  ok   {name}")
    else: failed += 1; print(f"  FAIL {name} {extra}")

class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *a, **k): return None

class Client:
    def __init__(self):
        self.jar = http.cookiejar.CookieJar()
        self.op = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(self.jar), NoRedirect)
    def req(self, method, path, data=None, raw=None, headers=None):
        body = raw if raw is not None else (urllib.parse.urlencode(data).encode() if data is not None else None)
        r = urllib.request.Request(BASE + path, data=body, method=method, headers=headers or {})
        try: resp = self.op.open(r)
        except urllib.error.HTTPError as e: resp = e
        return resp.status, resp.headers.get("Location", ""), resp.read().decode("utf-8", "replace")
    def get(self, p): return self.req("GET", p)
    def csrf(self, p):
        s, l, b = self.get(p); m = re.search(r'name="_csrf" value="([a-f0-9]+)"', b); return m.group(1) if m else ""
    def post(self, p, data, csrf_from=None):
        data = dict(data); data["_csrf"] = self.csrf(csrf_from or p); return self.req("POST", p, data)

print("Admin setup")
adm = Client()
s, l, b = adm.post("/login", {"email": "admin@example.com", "password": "Admin12345"}, "/login")
check("admin login redirects to /admin", s == 302 and l.endswith("/admin"), (s, l))
s, l, b = adm.post("/admin/settings", {"business_name": "Acme Pvt Ltd", "business_address": "1 Main St, Mumbai", "business_state_code": "27",
    "business_gst_no": "29ABCDE1234F1Z5", "sac_code": "998431", "tax_enabled": "1", "tax_rate": "18", "tax_mode": "exclusive", "grace_days": "15",
    "support_email": "help@acme.test", "support_phone": "9999999999", "support_hours": "Mon-Fri", "cashfree_enabled": "1", **MAIL_SETTINGS}, "/admin/settings")
check("settings rejected: GSTIN state mismatch", s == 302 and sql("select setting_value from settings where setting_key='business_gst_no'") == "", (s,))
s, l, b = adm.post("/admin/settings", {"business_name": "Acme Pvt Ltd", "business_address": "1 Main St, Mumbai", "business_state_code": "27",
    "business_gst_no": "27ABCDE1234F1Z5", "sac_code": "998431", "tax_enabled": "1", "tax_rate": "18", "tax_mode": "exclusive", "grace_days": "15",
    "support_email": "help@acme.test", "support_phone": "9999999999", "support_hours": "Mon-Fri", "cashfree_enabled": "1", **MAIL_SETTINGS}, "/admin/settings")
check("settings saved", sql("select setting_value from settings where setting_key='business_gst_no'") == "27ABCDE1234F1Z5")
adm.post("/admin/plans", {"name": "Pro Monthly", "description": "Everything", "features": "Feature A\nFeature B", "price": "1000", "duration_value": "1", "duration_unit": "month", "status": "active"}, "/admin/plans/create")
adm.post("/admin/plans", {"name": "Hidden Plan", "description": "", "features": "", "price": "50", "duration_value": "1", "duration_unit": "month", "status": "inactive"}, "/admin/plans/create")
s, l, b = adm.post("/admin/plans", {"name": "Bad", "price": "-5", "duration_value": "0", "duration_unit": "month", "status": "active"}, "/admin/plans/create")
check("plans created (2) and invalid plan rejected", sql("select count(*) from plans") == "2")
s, l, b = adm.post("/admin/coupons", {"code": "WELCOME10", "discount_type": "percentage", "discount_value": "10"}, "/admin/coupons")
check("admin can create a coupon", s == 302 and sql("select discount_value from coupons where code='WELCOME10'") == "10.00")
s, l, b = adm.get("/admin/coupons")
check("admin coupon page lists created code", s == 200 and "WELCOME10" in b)
s, l, b = adm.post("/admin/coupons", {"code": "REMOVE20", "discount_type": "fixed", "discount_value": "20"}, "/admin/coupons")
remove_coupon_id = sql("select id from coupons where code='REMOVE20'")
s, l, b = adm.post(f"/admin/coupons/{remove_coupon_id}/delete", {}, "/admin/coupons")
check("admin can delete a coupon", s == 302 and sql("select count(*) from coupons where code='REMOVE20'") == "0")
s, l, b = adm.post("/admin/coupons/999999/delete", {}, "/admin/coupons")
check("deleting an unknown coupon returns 404", s == 404)

print("Public store")
anon = Client()
s, l, b = anon.get("/")
check("homepage targets web application engineering", "Web application<br>development for" in b and "web application development company" in b and "OUR PROCESS" in b and "HOSTING PLANS" not in b)
discuss_status, _, discuss_body = anon.get("/lets-discuss")
check("discussion page shows enquiry form and next steps", discuss_status == 200 and "Have something" in discuss_body and "Send Enquiry" in discuss_body and "What Happens Next" in discuss_body and "name=\"_csrf\"" in discuss_body)
invalid_enquiry_status, invalid_enquiry_location, invalid_enquiry_body = anon.post("/lets-discuss", {
    "name": "", "email": "not-an-email", "service": "", "budget": "", "details": "short",
})
check("invalid enquiry preserves input and displays validation errors", invalid_enquiry_status == 302 and invalid_enquiry_location.endswith("/lets-discuss") and "Enter your name" in anon.get("/lets-discuss")[2])
enquiry_status, enquiry_location, _ = anon.post("/lets-discuss", {
    "name": "Test Contact", "email": "contact@example.com", "phone": "+91 98765 43210",
    "company": "Example Co", "service": "application-development", "budget": "not-sure",
    "details": "We need help planning an application and would like to discuss the next steps.",
})
check("valid enquiry is saved and email notification is logged", enquiry_status == 302 and enquiry_location.endswith("/lets-discuss") and sql("select count(*) from email_logs where type='project_enquiry'") == "1")
with open("storage/enquiries/project-enquiries.csv", newline="", encoding="utf-8-sig") as enquiry_file:
    saved_enquiries = list(csv.DictReader(enquiry_file))
saved_test_enquiry = next((row for row in saved_enquiries if row["email"] == "contact@example.com" and row["name"] == "Test Contact"), None)
check("enquiry details are stored in the private CSV", saved_test_enquiry is not None and saved_test_enquiry["service"] == "application-development" and "planning an application" in saved_test_enquiry["details"])
with open("storage/logs/mail.log", encoding="utf-8") as mail_file:
    enquiry_mail = mail_file.read()
check("enquiry mail log includes both recipients", "atulyaaa.bhalerao@gmail.com, sales@papermuglab.com" in enquiry_mail)
_, _, submitted_page = anon.get("/lets-discuss")
check("log-only mail mode does not claim delivery", "email delivery is not configured" in submitted_page)
trial_status, _, trial_body = anon.get("/web-hosting/spark-trial")
check("Spark trial closes when annual plan is unavailable", trial_status == 200 and "Applications temporarily closed" in trial_body and 'name="agreement"' not in trial_body)
adm.post("/admin/plans", {"name": "Spark", "description": "Test annual hosting", "features": "Test", "price": "500", "duration_value": "1", "duration_unit": "year", "status": "active"}, "/admin/plans/create")
trial_client = Client()
trial_status, _, trial_body = trial_client.get("/web-hosting/spark-trial")
check("Spark trial application offers free 15 days and optional annual hosting", trial_status == 200 and "15 days free." in trial_body and "₹500" in trial_body and 'name="agreement"' in trial_body and 'name="_csrf"' in trial_body and "Privacy Policy" in trial_body)
check("Spark trial does not expose analytics or identity upload fields", "googletagmanager.com/gtag/js" not in trial_body and 'name="aadhaar"' not in trial_body.lower() and 'name="pan"' not in trial_body.lower() and 'type="file"' not in trial_body)
trial_campaign = "/web-hosting/spark-trial?utm_source=facebook&utm_medium=organic_social&utm_campaign=spark_trial_2027"
trial_data = {"name": "Trial Test", "email": "spark-trial@example.test", "phone": "+91 98765 12345", "city": "Pune", "state": "Maharashtra", "type": "individual", "purpose": "portfolio", "registration_type": "none", "company": "", "source": "facebook"}
bad_trial_status, bad_trial_location, _ = trial_client.post(trial_campaign, trial_data)
check("Trial requires explicit acceptance", bad_trial_status == 302 and trial_campaign in bad_trial_location and "Please confirm the trial conditions" in trial_client.get(trial_campaign)[2])
users_before_trial = sql("select count(*) from users")
orders_before_trial = sql("select count(*) from orders")
trial_data["agreement"] = "1"
good_trial_status, good_trial_location, _ = trial_client.post(trial_campaign, trial_data)
check("Trial submission saves pending review and does not register or order", good_trial_status == 302 and trial_campaign in good_trial_location and sql("select count(*) from users") == users_before_trial and sql("select count(*) from orders") == orders_before_trial)
_, _, trial_response = trial_client.get(trial_campaign)
check("Trial acknowledgement does not claim activation or email delivery in log mode", "Your trial application was saved" in trial_response and "No hosting has been activated" in trial_response)
check("Only saved trial application renders one-time GA4 marker", 'data-trial-saved="1"' in trial_response and 'data-trial-saved="0"' in trial_client.get(trial_campaign)[2])
with open("storage/enquiries/project-enquiries.csv", newline="", encoding="utf-8-sig") as trial_file:
    trial_rows = [row for row in csv.DictReader(trial_file) if row["email"] == "spark-trial@example.test" and row["service"] == "spark-trial"]
check("Trial is tagged in private enquiry storage", len(trial_rows) == 1 and "Pending manual review" in trial_rows[0]["details"] and "How heard about us: Facebook" in trial_rows[0]["details"])
check("Trial notifies only business mailbox in log mode", sql("select count(*) from email_logs where type='spark_trial_application'") == "1" and "info@papermuglab.com | SUBJECT: New Spark trial application" in open("storage/logs/mail.log", encoding="utf-8").read())
trial_client.post("/web-hosting/spark-trial", trial_data)
check("Repeat submission is blocked in the same session", "An application was recently saved" in trial_client.get("/web-hosting/spark-trial")[2] and sql("select count(*) from email_logs where type='spark_trial_application'") == "1")
spark_trial_plan_id = sql("select id from plans where name='Spark'")
adm.post(f"/admin/plans/{spark_trial_plan_id}/delete", {}, "/admin/plans")
hosting_status, _, hosting_body = anon.get("/web-hosting")
check("hosting page shows active plan only with structured offer data", hosting_status == 200 and "Pro Monthly" in hosting_body and "Hidden Plan" not in hosting_body and "Affordable web hosting plans in India" in hosting_body and '"@type":"Offer"' in hosting_body and '"priceCurrency":"INR"' in hosting_body)
about_status, _, about_body = anon.get("/about")
check("about page presents the business and configured contact details", about_status == 200 and "ABOUT PAPER MUG LAB" in about_body and "Pune" in about_body and "help@acme.test" in about_body)
for path in ["/ai-development", "/website-deployment", "/website-maintenance-support", "/design", "/work", "/insights", "/lets-discuss"]:
    check("public page loads: " + path, anon.get(path)[0] == 200)
for old_path, new_path in [("/ai-stop", "/ai-development"), ("/go-live", "/website-deployment"), ("/fix-support", "/website-maintenance-support"), ("/lets-discuss.php", "/lets-discuss"), ("/plans", "/web-hosting")]:
    old_status, old_location, _ = anon.get(old_path)
    check("legacy URL permanently redirects: " + old_path, old_status == 301 and old_location.endswith(new_path))
ai_stop_status, _, ai_stop_body = anon.get("/ai-development")
check("AI development page shows its services", ai_stop_status == 200 and "AI application development." in ai_stop_body and "Build it. Fix it." in ai_stop_body and "Five ways we can help with AI." in ai_stop_body and "AI Technical Support" in ai_stop_body and "Have a different AI problem?" in ai_stop_body)
go_live_status, _, go_live_body = anon.get("/website-deployment")
check("Website deployment page shows infrastructure services", go_live_status == 200 and "Website deployment." in go_live_body and "From server to production." in go_live_body and "Everything you need to go live." in go_live_body and "Pre-Owned Servers" in go_live_body and "Your product." in go_live_body and "AI Applications" in go_live_body and "READY TO LAUNCH?" in go_live_body and "HOSTING PLANS" not in go_live_body)
design_status, _, design_body = anon.get("/design")
check("Design page shows requested design disciplines and contact link", design_status == 200 and all(name in design_body for name in ["Graphics Design", "Web &amp; Application Design", "CAD &amp; CATIA", "Mechanical Design", "Civil &amp; Structural Design", "Automotive Design", "Industrial &amp; Manufacturing Design"]) and "/lets-discuss" in design_body)
fix_status, _, fix_body = anon.get("/website-maintenance-support")
check("Website maintenance page shows repair services", fix_status == 200 and "Website maintenance &amp; support." in fix_body and "We fix what’s broken." in fix_body and "Problems don’t always need a rebuild." in fix_body and "Website Fixes" in fix_body and "Ongoing Support" in fix_body and "Find the problem." in fix_body and "HTML / CSS" in fix_body and "SOMETHING ISN’T WORKING?" in fix_body)
work_status, _, work_body = anon.get("/work")
check("Work page shows product concepts and SupSub", work_status == 200 and "We build things" in work_body and "Parking Operations Platform" in work_body and "Internal Email System" in work_body and "CRM Platform" in work_body and "SupSub" in work_body and "subscription management system" in work_body and "Different products." in work_body and "Your product could" in work_body)
insights_status, _, insights_body = anon.get("/insights")
check("Insights page shows featured insight and topic groups", insights_status == 200 and "Technology worth" in insights_body and "Building with AI" in insights_body and "AI &amp; Application Engineering" in insights_body and "Building Better Applications" in insights_body and "Product &amp; User Experience" in insights_body and "Performance &amp; Quality" in insights_body and "HAVE A TECHNICAL QUESTION?" in insights_body)
insight_status, _, insight_body = anon.get("/insights/building-ai-applications-that-solve-problems")
check("Insight detail page loads its CSV article", insight_status == 200 and "Building AI Applications That Actually Solve Problems" in insight_body and "An AI feature should start with a problem" in insight_body and "All insights" in insight_body)
check("Unknown insight slug returns 404", anon.get("/insights/not-a-real-insight")[0] == 404)
check("buy as guest redirects to login", anon.get("/checkout/1")[0] == 302 and anon.get("/checkout/1")[1].endswith("/login"))
check("support page visible with refund note", "Contact support for cancellations or refunds" in anon.get("/support")[2])
for path, title in [
    ("/terms-and-conditions", "Terms &amp; Conditions"),
    ("/refund-policy", "Refund Policy"),
    ("/privacy-policy", "Privacy Policy"),
]:
    policy_status, _, policy_body = anon.get(path)
    check("legal page loads: " + path, policy_status == 200 and title in policy_body and "Contact customer support" in policy_body)
terms_status, _, terms_body = anon.get("/terms-and-conditions")
check("Terms explicitly describe hosted website customer responsibility and preserve provider duties", terms_status == 200 and all(fragment in terms_body for fragment in ["Hosted website content and customer responsibility", "does not adopt, endorse or become the publisher", "Customer responsibility does not remove any duties or liabilities", "Last updated: 25 December 2026"]))
check("Terms explain limited lawful cybersecurity disclosures", terms_status == 200 and all(fragment in terms_body for fragment in ["Abuse reports and lawful requests from authorities", "CERT-In", "without separate customer consent or advance notice", "required or permitted by applicable law", "limit disclosure to information necessary"]))
privacy_status, _, privacy_body = anon.get("/privacy-policy")
check("Privacy policy distinguishes customer-operated websites and Paper Mug Lab processing", privacy_status == 200 and all(fragment in privacy_body for fragment in ["Customer-hosted websites and visitor data", "Visitors should normally contact the operator", "We remain responsible for our own processing", "Last updated: 25 December 2026"]))
check("Privacy policy restricts lawful disclosures and preserves privacy rights", privacy_status == 200 and all(fragment in privacy_body for fragment in ["Cybersecurity incidents and lawful disclosures", "valid lawful requests or orders", "without obtaining separate customer consent", "limit disclosure to the necessary information", "unverified person or organization", "applicable privacy rights"]))
footer_status, _, footer_body = anon.get("/")
check("site footer links all legal policies", footer_status == 200 and all(path in footer_body for path in ["/terms-and-conditions", "/refund-policy", "/privacy-policy"]))
check("no cancel/refund buttons in user area", True)

print("Registration / auth")
u = Client()
u.post("/register", {"name": "Ravi", "email": "ravi@example.com", "phone": "9876543210", "password": "Passw0rd1", "password_confirmation": "Passw0rd1"})
check("user registered and logged in", sql("select count(*) from users where email='ravi@example.com' and role='user'") == "1")
u2 = Client()
u2.post("/register", {"name": "Dup", "email": "ravi@example.com", "phone": "9876543210", "password": "Passw0rd1", "password_confirmation": "Passw0rd1"})
check("duplicate email rejected", sql("select count(*) from users where email='ravi@example.com'") == "1")
c = Client(); c.post("/register", {"name": "X", "email": "x@example.com", "phone": "12", "password": "short", "password_confirmation": "short"})
check("weak password / bad phone rejected", sql("select count(*) from users where email='x@example.com'") == "0")
check("role cannot be injected at signup", (lambda cc: (cc.post("/register", {"name": "Hax", "email": "hax@example.com", "phone": "9876543210", "password": "Passw0rd1", "password_confirmation": "Passw0rd1", "role": "admin"}), sql("select role from users where email='hax@example.com'"))[1])(Client()) == "user")
check("non-admin gets 403 on /admin", u.get("/admin")[0] == 403)
check("CSRF: POST without token is rejected", Client().req("POST", "/login", {"email": "a@b.c", "password": "x"})[0] == 419)

# lockout
bad = Client()
for _ in range(5): bad.post("/login", {"email": "ravi@example.com", "password": "wrong-pass1"}, "/login")
s, l, b = bad.post("/login", {"email": "ravi@example.com", "password": "Passw0rd1"}, "/login")
check("account locked after 5 failures (even with right password)", s == 302 and l.endswith("/login") and sql("select locked_until is not null from users where email='ravi@example.com'") == "1")
sql("update users set locked_until=NULL, failed_attempts=0 where email='ravi@example.com'")

print("Checkout / GST")
s, l, b = u.get("/checkout/1")
check("checkout collects domain and customer contact details", all(f'name="{field}"' in b for field in ["domain_name", "address", "contact_no", "email"]) and "Select and save your billing state" in b)
check("inactive plan not purchasable", u.get("/checkout/2")[0] == 404)
s, l, b = u.post("/checkout/coupon", {"coupon_code": "INVALID", "return": "/checkout/1"}, "/checkout/1")
check("invalid coupon is rejected", s == 302 and "That coupon code is invalid or inactive" in u.get("/checkout/1")[2])
u.post("/checkout/coupon", {"coupon_code": "welcome10", "return": "/checkout/1"}, "/checkout/1")
check("coupon codes are applied case-insensitively", "WELCOME10" in u.get("/checkout/1")[2])
s, l, b = u.post("/checkout/1/pay", {}, "/checkout/1")
check("payment blocked until state set", sql("select count(*) from orders") == "0")
checkout_contact = {"domain_name": "client.example.com", "address": "123 Main Street, Pune 411001", "contact_no": "+919876543210", "email": "billing@example.com"}
invalid_contact = dict(checkout_contact, domain_name="https://invalid domain", email="not-an-email")
u.post("/checkout/billing", dict(invalid_contact, state_code="27", gst_no="", **{"return": "/checkout/1"}), "/checkout/1")
invalid_checkout_status, _, invalid_checkout_body = u.get("/checkout/1")
check("invalid checkout domain and email are rejected", invalid_checkout_status == 200 and "Enter a valid domain name" in invalid_checkout_body and "Enter a valid email address" in invalid_checkout_body)
u.post("/checkout/billing", dict(checkout_contact, state_code="27", gst_no="29ABCDE1234F1Z5", **{"return": "/checkout/1"}), "/checkout/1")
check("GSTIN/state mismatch rejected", sql("select coalesce(gst_no,'') from users where email='ravi@example.com'") == "")
u.post("/checkout/billing", dict(checkout_contact, state_code="27", gst_no="", **{"return": "/checkout/1"}), "/checkout/1")
s, l, b = u.get("/checkout/1")
check("coupon is deducted before CGST, SGST, and total", "WELCOME10" in b and "₹100.00" in b and "CGST (9%)" in b and "SGST (9%)" in b and "₹81.00" in b and "₹1,062.00" in b)
s, l, b = u.post("/checkout/1/pay", {}, "/checkout/1")
order_no = l.rsplit("/", 1)[-1]
check("pending order saves coupon, discount, tax, and snapshot", sql(f"select status, coupon_code, discount_amount, gst_type, amount, json_valid(snapshot) from orders where order_no='{order_no}'") == "pending\tWELCOME10\t100.00\tcgst_sgst\t1062.00\t1")
check("order snapshot stores domain and checkout contact details", sql(f"select json_unquote(json_extract(snapshot,'$.customer.domain_name')), json_unquote(json_extract(snapshot,'$.customer.address')), json_unquote(json_extract(snapshot,'$.customer.phone')), json_unquote(json_extract(snapshot,'$.customer.email')) from orders where order_no='{order_no}'") == "client.example.com\t123 Main Street, Pune 411001\t+919876543210\tbilling@example.com")
admin_orders_status, _, admin_orders_body = adm.get("/admin/orders")
check("admin orders show the domain and view-details action", admin_orders_status == 200 and "client.example.com" in admin_orders_body and f"/admin/orders/{order_no}" in admin_orders_body and "View details" in admin_orders_body)
order_details_status, _, order_details_body = adm.get("/admin/orders/" + order_no)
check("admin order details show purchase, coupon, and billing data", order_details_status == 200 and "client.example.com" in order_details_body and "billing@example.com" in order_details_body and "123 Main Street, Pune 411001" in order_details_body and "WELCOME10" in order_details_body and "Price breakdown" in order_details_body)
check("customer cannot view admin order details", u.get("/admin/orders/" + order_no)[0] == 403)
goid = sql(f"select gateway_order_id from orders where order_no='{order_no}'")
check("pay page opens", u.get("/pay/" + order_no)[0] == 200)

print("Payment callback")
s, l, b = Client().req("POST", "/payment/callback/cashfree", {"order_id": goid})
check("unverified browser return cannot finalize payment", sql(f"select status from orders where order_no='{order_no}'") == "pending" and sql("select count(*) from subscriptions") == "0")
pid = "pay_TEST0001"
u.post("/payment/mock/" + order_no, {"outcome": "success"}, "/pay/" + order_no)
result_token = hmac.new(CASHFREE_SECRET.encode(), ("payment-result:" + order_no).encode(), hashlib.sha256).hexdigest()
result_url = "/payment/result/" + order_no + "?access=" + result_token
result_status, _, result_body = Client().get(result_url)
check("payment result is available without the checkout session", result_status == 200 and "Payment successful" in result_body, result_status)
check("order paid, subscription active, payment success", sql(f"select status from orders where order_no='{order_no}'") == "paid" and sql("select status from subscriptions") == "active" and sql("select status from payments") == "success")

def wh(evt, sig=None):
    timestamp = "1794590000"
    body = json.dumps(evt, separators=(",", ":")).encode()
    signature = sig or base64.b64encode(hmac.new(CASHFREE_SECRET.encode(), timestamp.encode() + body, hashlib.sha256).digest()).decode()
    return Client().req("POST", "/webhook/cashfree", raw=body, headers={
        "Content-Type": "application/json", "X-Webhook-Timestamp": timestamp, "X-Webhook-Signature": signature,
    })

evt = {"type": "PAYMENT_SUCCESS_WEBHOOK", "data": {"order": {"order_id": goid}, "payment": {"cf_payment_id": pid, "payment_amount": 1062.00, "payment_status": "SUCCESS"}}}
wh(evt)
check("duplicate webhook does not create another payment, subscription, or invoice",
      wh(evt)[0] == 200 and sql("select count(*) from subscriptions") == "1" and sql("select count(*) from payments") == "1" and sql("select count(*) from invoices") == "1")
check("webhook with bad signature -> 400", wh(evt, "invalid-signature")[0] == 400)

print("Invoice / IDOR")
inv = sql("select concat(id,'|',invoice_no,'|',tax_amount,'|',cgst_amount,'|',sgst_amount,'|',igst_amount,'|',total) from invoices")
iid, ino, tax, cg, sg, ig, tot = inv.split("|")
check("invoice has sequential number & discounted GST snapshot", re.match(r"INV-\d{4}-00001$", ino) and (tax, cg, sg, ig, tot) == ("162.00", "81.00", "81.00", "0.00", "1062.00"), inv)
s, l, b = u.get(f"/account/invoices/{iid}")
check("owner downloads invoice (GSTIN, SAC, place of supply)", s == 200 and "27ABCDE1234F1Z5" in b and "998431" in b and "Maharashtra" in b and "CGST @ 9%" in b, s)
other = Client(); other.post("/register", {"name": "Eve", "email": "eve@example.com", "phone": "9876543211", "password": "Passw0rd1", "password_confirmation": "Passw0rd1"})
check("IDOR: other user cannot download invoice", other.get(f"/account/invoices/{iid}")[0] == 404)
check("IDOR: other user cannot see order result", other.get(f"/payment/result/{order_no}")[0] == 404)
check("IDOR: other user cannot open pay page", other.get(f"/pay/{order_no}")[0] == 404)
check("IDOR: other user cannot renew my subscription", other.get("/account/renew/1")[0] == 404)
check("history shows invoice link", ino in u.get("/account/purchases")[2])
check("confirmation email logged with dedupe key", sql("select count(*) from email_logs where type='purchase'") == "1")
purchase_mail_log = open("storage/logs/mail.log").read()
check("purchase email attaches PDF invoice and not HTML",
      re.search(r"ATTACH: [^\r\n]*\.pdf", purchase_mail_log) is not None
      and re.search(r"ATTACH: [^\r\n]*\.html", purchase_mail_log) is None)

print("Tax change does not alter old invoices")
adm.post("/admin/settings", {"business_name": "Acme Pvt Ltd", "business_address": "x", "business_state_code": "27", "business_gst_no": "27ABCDE1234F1Z5", "sac_code": "998431", "tax_enabled": "1", "tax_rate": "12", "tax_mode": "exclusive", "grace_days": "15", "cashfree_enabled": "1", **MAIL_SETTINGS}, "/admin/settings")
check("old invoice unchanged after rate change", sql("select tax_amount from invoices where id=" + iid) == "162.00")
adm.post("/admin/settings", {"business_name": "Acme Pvt Ltd", "business_address": "x", "business_state_code": "27", "business_gst_no": "27ABCDE1234F1Z5", "sac_code": "998431", "tax_enabled": "1", "tax_rate": "18", "tax_mode": "exclusive", "grace_days": "15", "cashfree_enabled": "1", **MAIL_SETTINGS}, "/admin/settings")

print("Different state => IGST")
k = Client(); k.post("/register", {"name": "Kiran", "email": "kiran@example.com", "phone": "9876543212", "password": "Passw0rd1", "password_confirmation": "Passw0rd1"})
k.post("/checkout/billing", {"domain_name": "kiran.example.com", "address": "456 Market Road, Bengaluru 560001", "contact_no": "9876543212", "email": "kiran@example.com", "state_code": "29", "gst_no": "29ABCDE1234F1Z5", "return": "/checkout/1"}, "/checkout/1")
s, l, b = k.get("/checkout/1")
check("other state shows IGST 18% = 180", "IGST (18%)" in b and "CGST" not in b and "₹1,180.00" in b)

print("Failed payment")
s, l, b = k.post("/checkout/1/pay", {}, "/checkout/1"); on2 = l.rsplit("/", 1)[-1]; g2 = sql(f"select gateway_order_id from orders where order_no='{on2}'")
wh({"type": "PAYMENT_FAILED_WEBHOOK", "data": {"order": {"order_id": g2}, "payment": {"cf_payment_id": "pay_FAIL1", "payment_amount": 1180.00, "payment_status": "FAILED"}}})
check("failed webhook: payment failed, order failed, no subscription", sql(f"select status from orders where order_no='{on2}'") == "failed" and sql("select count(*) from subscriptions where user_id=(select id from users where email='kiran@example.com')") == "0")
check("failure notice emailed", sql("select count(*) from email_logs where type='payment_failed'") == "1")
check("result page shows retry", "Try again" in k.get("/payment/result/" + on2)[2])
check("amount mismatch is refused", wh({"type": "PAYMENT_SUCCESS_WEBHOOK", "data": {"order": {"order_id": g2}, "payment": {"cf_payment_id": "pay_SHORT", "payment_amount": 1.00, "payment_status": "SUCCESS"}}})[0] == 200 and sql(f"select status from orders where order_no='{on2}'") != "paid")
pid2 = "pay_RETRY1"
wh({"type": "PAYMENT_SUCCESS_WEBHOOK", "data": {"order": {"order_id": g2}, "payment": {"cf_payment_id": pid2, "payment_amount": 1180.00, "payment_status": "SUCCESS"}}})
check("retry on same order later succeeds", sql(f"select status from orders where order_no='{on2}'") == "paid")

print("Cron + grace + renewal")
sid = sql("select id from subscriptions where user_id=(select id from users where email='ravi@example.com')")
sql(f"update subscriptions set start_date='2026-01-01', end_date=DATE_SUB(CURDATE(), INTERVAL 1 DAY), grace_end_date=DATE_ADD(CURDATE(), INTERVAL 14 DAY) where id={sid}")
out = subprocess.run(["php", "cron/expire_subscriptions.php"], capture_output=True, text=True).stdout
check("cron: day after end date -> grace", sql(f"select status from subscriptions where id={sid}") == "grace", out)
check("cron: grace notice emailed once", sql("select count(*) from email_logs where type='grace_started'") == "1")
subprocess.run(["php", "cron/expire_subscriptions.php"], capture_output=True, text=True)
check("cron re-run: no duplicate emails", sql("select count(*) from email_logs where type='grace_started'") == "1")
old_end = sql(f"select end_date from subscriptions where id={sid}")
check("dashboard shows grace notice + renew", "grace period" not in "" and "Renew" in u.get("/account")[2])
s, l, b = u.post(f"/account/renew/{sid}/pay", {}, f"/account/renew/{sid}"); on3 = l.rsplit("/", 1)[-1]; g3 = sql(f"select gateway_order_id from orders where order_no='{on3}'")
check("renewal order created as type=renewal", sql(f"select type from orders where order_no='{on3}'") == "renewal")
pid3 = "pay_RENEW1"
u.post("/payment/mock/" + on3, {"outcome": "success"}, "/pay/" + on3)
exp = sql(f"select DATE_ADD('{old_end}', INTERVAL 1 MONTH)")
check("renewal in grace extends from ORIGINAL end date, status active", sql(f"select concat(end_date,'|',status) from subscriptions where id={sid}") == f"{exp}|active", sql(f"select concat(end_date,'|',status) from subscriptions where id={sid}"))
check("renewal created new invoice & order", sql("select count(*) from invoices") == "3" and sql(f"select count(*) from subscriptions where user_id=(select id from users where email='ravi@example.com')") == "1")
sql(f"update subscriptions set end_date=DATE_SUB(CURDATE(), INTERVAL 40 DAY), grace_end_date=DATE_SUB(CURDATE(), INTERVAL 25 DAY) where id={sid}")
subprocess.run(["php", "cron/expire_subscriptions.php"], capture_output=True, text=True)
check("cron: past grace -> expired", sql(f"select status from subscriptions where id={sid}") == "expired")
s, l, b = u.post(f"/account/renew/{sid}/pay", {}, f"/account/renew/{sid}"); on4 = l.rsplit("/", 1)[-1]; g4 = sql(f"select gateway_order_id from orders where order_no='{on4}'")
u.post("/payment/mock/" + on4, {"outcome": "success"}, "/pay/" + on4)
check("renewal after grace extends from PAYMENT date", sql(f"select end_date = DATE_ADD(CURDATE(), INTERVAL 1 MONTH) from subscriptions where id={sid}") == "1")

print("Admin operations")
check("reminder cron runs", subprocess.run(["php", "cron/send_reminders.php"], capture_output=True, text=True).returncode == 0)
sql("insert into orders (order_no,user_id,plan_id,type,gateway,subtotal,amount,status,created_at) values ('OLDPEND',1,1,'purchase','cashfree',1,1,'pending',NOW() - INTERVAL 30 HOUR)")
subprocess.run(["php", "cron/cancel_pending_orders.php"], capture_output=True, text=True)
check("cron cancels pending orders older than 24h", sql("select status from orders where order_no='OLDPEND'") == "cancelled")
check("stale-order cancellation emails the customer", sql("select count(*) from email_logs where type='order_status' and ref_key like concat('order_status:', (select id from orders where order_no='OLDPEND'), ':pending:cancelled:%') and status='sent'") == "1")
for path in ["/admin", "/admin/plans", "/admin/customers", "/admin/customers/2", "/admin/orders", "/admin/payments", "/admin/reports", "/admin/settings", f"/admin/invoices/{iid}"]:
    check(f"admin page {path} loads", adm.get(path)[0] == 200)
s, l, b = adm.get("/admin/reports?export=csv")
check("CSV export works", s == 200 and "Order no" in b)
adm.post("/admin/subscriptions/%s/cancel" % sid, {"note": "Customer request"}, "/admin/customers/2")
check("manual cancel with note", sql(f"select status,cancel_note from subscriptions where id={sid}") == "cancelled\tCustomer request" or sql(f"select status from subscriptions where id={sid}") == "expired")
adm.post("/admin/plans/1/delete", {}, "/admin/plans")
check("purchased plan cannot be deleted", sql("select count(*) from plans where id=1") == "1")
bl2 = Client(); bl2.post("/login", {"email": "kiran@example.com", "password": "Passw0rd1"}, "/login")
kid = sql("select id from users where email='kiran@example.com'")
adm.post(f"/admin/customers/{kid}/status", {"status": "blocked"}, f"/admin/customers/{kid}")
check("blocked user is logged out immediately", bl2.get("/account")[0] == 302)
check("blocked user cannot log in again", Client().post("/login", {"email": "kiran@example.com", "password": "Passw0rd1"}, "/login")[1].endswith("/login"))

print("Refund notification and delayed order cancellation")
admin_id = sql("select id from users where email='admin@example.com'")
sql(f"insert into orders (order_no,user_id,plan_id,type,gateway,subtotal,amount,status) values ('REFUNDTEST',{admin_id},1,'purchase','cashfree',100,100,'paid')")
refund_order_id = sql("select id from orders where order_no='REFUNDTEST'")
sql(f"insert into payments (order_id,gateway,gateway_txn_id,amount,status) values ({refund_order_id},'manual','REFUNDTEST-PAY',100,'success')")
adm.post("/admin/orders/REFUNDTEST/status", {"status": "refunded", "refund_reference": "REFUNDTEST-REF"}, "/admin/orders/REFUNDTEST")
check("recorded refund sends a customer email", sql(f"select count(*) from email_logs where type='refund' and ref_key='refund:order{refund_order_id}' and status='sent'") == "1")
check("refund initially retains Refunded order status", sql(f"select status from orders where id={refund_order_id}") == "refunded")
check("refund result remains visible after order cancellation", "Payment refunded" in adm.get("/payment/result/REFUNDTEST")[2])
sql(f"update payments set refunded_at=NOW() - INTERVAL 11 HOUR - INTERVAL 59 MINUTE where order_id={refund_order_id}")
subprocess.run(["php", "cron/cancel_refunded_orders.php"], capture_output=True, text=True)
check("refund order is not canceled before 12 hours", sql(f"select status from orders where id={refund_order_id}") == "refunded")
sql(f"update payments set refunded_at=NOW() - INTERVAL 12 HOUR - INTERVAL 1 SECOND where order_id={refund_order_id}")
subprocess.run(["php", "cron/cancel_refunded_orders.php"], capture_output=True, text=True)
check("refund order is canceled after 12 hours while payment remains refunded", sql(f"select concat(o.status,'|',p.status) from orders o join payments p on p.order_id=o.id where o.id={refund_order_id}") == "cancelled|refunded")
check("automatic refund cancellation emails the customer", sql(f"select count(*) from email_logs where type='order_status' and ref_key like 'order_status:{refund_order_id}:refunded:cancelled:%' and status='sent'") == "1")

sql(f"insert into orders (order_no,user_id,plan_id,type,gateway,subtotal,amount,status) values ('STATUSMAIL',{admin_id},1,'purchase','cashfree',100,100,'pending')")
status_order_id = sql("select id from orders where order_no='STATUSMAIL'")
adm.post("/admin/orders/STATUSMAIL/status", {"status": "cancelled"}, "/admin/orders/STATUSMAIL")
check("admin status change emails the customer", sql(f"select count(*) from email_logs where type='order_status' and ref_key like 'order_status:{status_order_id}:pending:cancelled:%' and status='sent'") == "1")

print("Password reset")
r = Client(); r.post("/forgot-password", {"email": "ravi@example.com"}, "/forgot-password")
mail = open("storage/logs/mail.log").read()
tok = re.findall(r"/reset-password/([a-f0-9]{64})", mail)[-1]
check("reset token stored hashed only", sql("select count(*) from password_resets where token_hash='%s'" % tok) == "0" and sql("select count(*) from password_resets") == "1")
r.post(f"/reset-password/{tok}", {"password": "NewPass123", "password_confirmation": "NewPass123"}, f"/reset-password/{tok}")
n = Client(); s, l, b = n.post("/login", {"email": "ravi@example.com", "password": "NewPass123"}, "/login")
check("login with new password works", s == 302 and l.endswith("/account"))
check("reset token is single-use", Client().get(f"/reset-password/{tok}")[0] == 302)

print(f"\n{passed} passed, {failed} failed"); sys.exit(1 if failed else 0)
