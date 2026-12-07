-- Seed data: default settings + all Indian states/UTs with GST state codes
-- UTGST applies (is_ut_no_legislature = 1) for UTs without a legislature.
SET NAMES utf8mb4;

INSERT INTO states (state_code, name, is_ut_no_legislature) VALUES
('01','Jammu and Kashmir',0),
('02','Himachal Pradesh',0),
('03','Punjab',0),
('04','Chandigarh',1),
('05','Uttarakhand',0),
('06','Haryana',0),
('07','Delhi',0),
('08','Rajasthan',0),
('09','Uttar Pradesh',0),
('10','Bihar',0),
('11','Sikkim',0),
('12','Arunachal Pradesh',0),
('13','Nagaland',0),
('14','Manipur',0),
('15','Mizoram',0),
('16','Tripura',0),
('17','Meghalaya',0),
('18','Assam',0),
('19','West Bengal',0),
('20','Jharkhand',0),
('21','Odisha',0),
('22','Chhattisgarh',0),
('23','Madhya Pradesh',0),
('24','Gujarat',0),
('26','Dadra and Nagar Haveli and Daman and Diu',1),
('27','Maharashtra',0),
('29','Karnataka',0),
('30','Goa',0),
('31','Lakshadweep',1),
('32','Kerala',0),
('33','Tamil Nadu',0),
('34','Puducherry',0),
('35','Andaman and Nicobar Islands',1),
('36','Telangana',0),
('37','Andhra Pradesh',0),
('38','Ladakh',1)
ON DUPLICATE KEY UPDATE name = VALUES(name), is_ut_no_legislature = VALUES(is_ut_no_legislature);

INSERT INTO settings (setting_key, setting_value) VALUES
('business_name',''),('business_address',''),('business_logo',''),
('business_state_code',''),('business_gst_no',''),('sac_code',''),
('tax_enabled','1'),('tax_rate','18'),('tax_mode','exclusive'),
('grace_days','15'),
('support_email',''),('support_phone',''),('support_hours',''),
('mail_driver','log'),
('mail_from','no-reply@example.com'),('mail_from_name','Subscription Store'),
('cashfree_enabled','1'),('paypal_enabled','0')
ON DUPLICATE KEY UPDATE setting_key = setting_key;
