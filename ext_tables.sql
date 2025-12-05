CREATE TABLE tx_jaapprentals_domain_model_carlisting (
	owner int(11) unsigned DEFAULT '0' NOT NULL,
	model varchar(255) NOT NULL DEFAULT '',
	year varchar(255) NOT NULL DEFAULT '',
	make varchar(255) NOT NULL DEFAULT '',
	transmission varchar(255) NOT NULL DEFAULT '',
	price_per_day int(11) NOT NULL DEFAULT '0',
	fuel_type varchar(255) NOT NULL DEFAULT '',
	status int(11) NOT NULL DEFAULT '0',
	rating_value double(11,2) NOT NULL DEFAULT '0.00',
	address varchar(255) NOT NULL DEFAULT '',
	lattitude double(11,2) NOT NULL DEFAULT '0.00',
	longitude double(11,2) NOT NULL DEFAULT '0.00',
	number_of_trips int(11) NOT NULL DEFAULT '0',
	car_description text,
	guest_location_delivery smallint(1) unsigned NOT NULL DEFAULT '0',
	pictures int(11) unsigned NOT NULL DEFAULT '0',
	instant_book_car_location smallint(1) unsigned NOT NULL DEFAULT '0',
	instant_book_other_location smallint(1) unsigned NOT NULL DEFAULT '0',
	instant_book_guest_location smallint(1) unsigned NOT NULL DEFAULT '0',
	distance_from_choosen_location double(11,2) NOT NULL DEFAULT '0.00',
	availability int(11) NOT NULL DEFAULT '0',
	additional_rental_rules text,
	instant_booking smallint(1) unsigned NOT NULL DEFAULT '0',
	number_of_seats int(11) NOT NULL DEFAULT '0',
	features int(11) unsigned NOT NULL DEFAULT '0',
	category int(11) unsigned DEFAULT '0',
	additional_pickup_dropoff_locations int(11) unsigned NOT NULL DEFAULT '0',
	not_available_dates int(11) unsigned NOT NULL DEFAULT '0',
	color int(11) unsigned DEFAULT '0',
	type int(11) unsigned DEFAULT '0',
	reviews int(11) unsigned NOT NULL DEFAULT '0',
	rental_conditions int(11) unsigned NOT NULL DEFAULT '0'
);

CREATE TABLE fe_users (
	bookings_last_read int(11) NOT NULL DEFAULT '0',
	nic_front_page int(11) unsigned NOT NULL DEFAULT '0',
	nic_back_page int(11) unsigned NOT NULL DEFAULT '0',
	passport_page int(11) unsigned NOT NULL DEFAULT '0',
	id_document varchar(255) NOT NULL DEFAULT '',
	nic_number varchar(255) NOT NULL DEFAULT '',
	passport_number varchar(255) NOT NULL DEFAULT '',
	date_of_birth int(11) NOT NULL DEFAULT '0',
	verified_first_name varchar(255) NOT NULL DEFAULT '',
	verified_last_name varchar(255) NOT NULL DEFAULT '',
	account_verification_status varchar(255) NOT NULL DEFAULT '',
	redirect_url_after_verify varchar(255) NOT NULL DEFAULT '',
	number_of_rentals int(11) NOT NULL DEFAULT '0',
	admin_created_user smallint(1) unsigned NOT NULL DEFAULT '0',
	mobilephone varchar(255) NOT NULL DEFAULT '',
	phonenumber_without_country_code varchar(255) NOT NULL DEFAULT '',
	unencrypted_password varchar(255) NOT NULL DEFAULT '',
	car_listings int(11) unsigned NOT NULL DEFAULT '0',
	tx_extbase_type varchar(255) DEFAULT '' NOT NULL
);

CREATE TABLE tx_jaapprentals_domain_model_feature (
	name varchar(255) NOT NULL DEFAULT '',
	icon int(11) unsigned NOT NULL DEFAULT '0'
);

CREATE TABLE tx_jaapprentals_domain_model_category (
	name varchar(255) NOT NULL DEFAULT '',
	picture int(11) unsigned NOT NULL DEFAULT '0'
);

CREATE TABLE tx_jaapprentals_domain_model_pickupdropofflocation (
	carlisting int(11) unsigned DEFAULT '0' NOT NULL,
	address varchar(255) NOT NULL DEFAULT '',
	price varchar(255) NOT NULL DEFAULT ''
);

CREATE TABLE tx_jaapprentals_domain_model_notavailabledate (
	carlisting int(11) unsigned DEFAULT '0' NOT NULL,
	booking int(11) unsigned DEFAULT '0' NOT NULL,
	date varchar(255) NOT NULL DEFAULT ''
);

CREATE TABLE tx_jaapprentals_domain_model_vehiclemark (
	name varchar(255) NOT NULL DEFAULT '',
	models int(11) unsigned NOT NULL DEFAULT '0'
);

CREATE TABLE tx_jaapprentals_domain_model_vehiclemodel (
	vehiclemark int(11) unsigned DEFAULT '0' NOT NULL,
	name varchar(255) NOT NULL DEFAULT ''
);

CREATE TABLE tx_jaapprentals_domain_model_listingdemand (
	location varchar(255) NOT NULL DEFAULT '',
	pickup_date varchar(255) NOT NULL DEFAULT '',
	return_date varchar(255) NOT NULL DEFAULT '',
	longitude double(11,2) NOT NULL DEFAULT '0.00',
	latitude double(11,2) NOT NULL DEFAULT '0.00',
	make varchar(255) NOT NULL DEFAULT '',
	transmission varchar(255) NOT NULL DEFAULT '',
	year varchar(255) NOT NULL DEFAULT '',
	fuel_type varchar(255) NOT NULL DEFAULT '',
	color int(11) NOT NULL DEFAULT '0',
	vehicle_type int(11) NOT NULL DEFAULT '0',
	pickup_time varchar(255) NOT NULL DEFAULT '',
	dropoff_time varchar(255) NOT NULL DEFAULT '',
	sort_by varchar(255) NOT NULL DEFAULT '',
	model varchar(255) NOT NULL DEFAULT ''
);

CREATE TABLE tx_jaapprentals_domain_model_vehiclecolor (
	name varchar(255) NOT NULL DEFAULT '',
	code varchar(255) NOT NULL DEFAULT ''
);

CREATE TABLE tx_jaapprentals_domain_model_vehicletype (
	name varchar(255) NOT NULL DEFAULT '',
	icon int(11) unsigned NOT NULL DEFAULT '0'
);

CREATE TABLE tx_jaapprentals_domain_model_booking (
	status varchar(255) NOT NULL DEFAULT '',
	start_date varchar(255) NOT NULL DEFAULT '',
	start_time varchar(255) NOT NULL DEFAULT '',
	end_time varchar(255) NOT NULL DEFAULT '',
	end_date varchar(255) NOT NULL DEFAULT '',
	location varchar(255) NOT NULL DEFAULT '',
	timestamp_booking_accepted int(11) NOT NULL DEFAULT '0',
	end_timestamp int(11) NOT NULL DEFAULT '0',
	start_timestamp int(11) NOT NULL DEFAULT '0',
	review_open int(11) NOT NULL DEFAULT '0',
	review_ready_for_posting int(11) NOT NULL DEFAULT '0',
	guest_has_written_review int(11) NOT NULL DEFAULT '0',
	owner_has_written_review int(11) NOT NULL DEFAULT '0',
	review_window_close_timestamp int(11) NOT NULL DEFAULT '0',
	after_two_days_review_reminder_sent int(11) NOT NULL DEFAULT '0',
	reconfirmation_status varchar(255) NOT NULL DEFAULT '',
	reconfirmation_status_set_timestamp int(11) NOT NULL DEFAULT '0',
	duration varchar(255) NOT NULL DEFAULT '',
	total_amount varchar(255) NOT NULL DEFAULT '',
	guest int(11) unsigned DEFAULT '0',
	owner int(11) unsigned DEFAULT '0',
	listing int(11) unsigned DEFAULT '0',
	reviews int(11) unsigned NOT NULL DEFAULT '0',
	shortlink int(11) unsigned DEFAULT '0',
	conversation int(11) unsigned DEFAULT '0',
	not_available_dates int(11) unsigned NOT NULL DEFAULT '0'
);

CREATE TABLE tx_jaapprentals_domain_model_review (
	carlisting int(11) unsigned DEFAULT '0' NOT NULL,
	booking int(11) unsigned DEFAULT '0' NOT NULL,
	rating int(11) NOT NULL DEFAULT '0',
	content text NOT NULL DEFAULT '',
	show_review int(11) NOT NULL DEFAULT '0',
	date_submitted int(11) NOT NULL DEFAULT '0',
	review_window_close_timestamp int(11) NOT NULL DEFAULT '0',
	reviewer int(11) unsigned DEFAULT '0',
	guest int(11) unsigned DEFAULT '0'
);

CREATE TABLE tx_jaapprentals_domain_model_shortlink (
	shorlink_id int(11) NOT NULL DEFAULT '0',
	full_link varchar(255) NOT NULL DEFAULT ''
);

CREATE TABLE tx_jaapprentals_domain_model_conversation (
	host_is_typing varchar(255) NOT NULL DEFAULT '',
	guest_is_typing varchar(255) NOT NULL DEFAULT '',
	listing int(11) unsigned DEFAULT '0',
	host int(11) unsigned DEFAULT '0',
	guest int(11) unsigned DEFAULT '0',
	messages int(11) unsigned NOT NULL DEFAULT '0',
	last_message int(11) unsigned DEFAULT '0'
);

CREATE TABLE tx_jaapprentals_domain_model_message (
	conversation int(11) unsigned DEFAULT '0' NOT NULL,
	content text NOT NULL DEFAULT '',
	created_timestamp int(11) NOT NULL DEFAULT '0',
	unread int(11) NOT NULL DEFAULT '0',
	author int(11) unsigned DEFAULT '0',
	reciever int(11) unsigned DEFAULT '0'
);

CREATE TABLE tx_jaapprentals_domain_model_rentalconditions (
	name varchar(255) NOT NULL DEFAULT '',
	icon int(11) unsigned NOT NULL DEFAULT '0'
);

CREATE TABLE tx_jaapprentals_carlisting_feature_mm (
	uid_local int(11) unsigned DEFAULT '0' NOT NULL,
	uid_foreign int(11) unsigned DEFAULT '0' NOT NULL,
	sorting int(11) unsigned DEFAULT '0' NOT NULL,
	sorting_foreign int(11) unsigned DEFAULT '0' NOT NULL,

	PRIMARY KEY (uid_local,uid_foreign),
	KEY uid_local (uid_local),
	KEY uid_foreign (uid_foreign)
);

CREATE TABLE tx_jaapprentals_carlisting_rentalconditions_mm (
	uid_local int(11) unsigned DEFAULT '0' NOT NULL,
	uid_foreign int(11) unsigned DEFAULT '0' NOT NULL,
	sorting int(11) unsigned DEFAULT '0' NOT NULL,
	sorting_foreign int(11) unsigned DEFAULT '0' NOT NULL,

	PRIMARY KEY (uid_local,uid_foreign),
	KEY uid_local (uid_local),
	KEY uid_foreign (uid_foreign)
);

## EXTENSION BUILDER DEFAULTS END TOKEN - Everything BEFORE this line is overwritten with the defaults of the extension builder

CREATE TABLE fe_users (
    bookings_last_read int(11) unsigned DEFAULT '0' NOT NULL,
		tx_jaapprentals_socialidentifier varchar(255) DEFAULT '' NOT NULL,
		tx_jaapprentals_account_verified tinyint(1) DEFAULT '0' NOT NULL,
		nic_front_page int(11) DEFAULT '0' NOT NULL,
		nic_back_page int(11) DEFAULT '0' NOT NULL,
		account_verification_status varchar(255) DEFAULT 'data_not_submitted' NOT NULL
);

CREATE TABLE tx_jaapprentals_domain_model_conversation (
	host_is_typing enum('no','yes') NOT NULL,
	guest_is_typing enum('no','yes') NOT NULL,
);

CREATE TABLE tx_jaapprentals_domain_model_message (
	unread int(11) DEFAULT '1' NOT NULL,
);

CREATE TABLE tx_jaapprentals_domain_model_carlisting (
  availability int(11) DEFAULT '1' NOT NULL,
);