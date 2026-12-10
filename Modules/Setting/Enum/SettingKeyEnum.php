<?php

namespace Modules\Setting\Enum;

use Modules\User\Entities\User;
use App\interface\EnumHasNameInterface;
use Modules\Setting\Interface\SettingTypeInterface;
use Modules\Setting\Interface\SettingHasCacheInterface;
use Modules\Setting\Interface\SettingHasOptionInterface;
use Modules\Setting\Interface\SettingRenderAbleInterface;

enum SettingKeyEnum: int implements EnumHasNameInterface, SettingTypeInterface, SettingHasCacheInterface, SettingRenderAbleInterface, SettingHasOptionInterface
{
    case DEFAULT_EXERCISE_STATUS = 1;
    case SITE_LOGO_URL = 2;
    case SITE_TITLE = 3;
    case APPOINTMENT_STATUS = 4;
    case APPOINTMENT_DESCRIPTION_STATUS = 5;
    case APPOINTMENT_STORE_FROM_ID_STATUS = 75;
    case APPOINTMENT_DESCRIPTION = 6;
    case APPOINTMENT_CANCEL_DESCRIPTION = 7;
    case APPOINTMENT_USER_PERESENT_STATUS_REGISTRATION = 8;
    case APPOINTMENT_DEADLINE_VIA_ADMIN = 9;
    case APPOINTMENT_DEADLINE_VIA_USER = 10;
    case SITE_SLIDER_TITLE = 11;
    case APPOINTMENT_DESCRIPTION_IN_CHECKOUT_PAGE_REFUND = 12;
    case APPOINTMENT_FOR_OTHERS_STATUS = 13;
    case APPOINTMENT_MORE_THAT_ONE_PER_DAY = 14;
    case APPOINTMENT_SET_APPOINTMENT_WITH_DOCUMENT_NUMBER = 220;
    case APPOINTMENT_SHOW_DESCRIPTION_IN_APP_LIST = 221;
    case FOOTER_DESCRIPTION = 15;
    case INSTAGRAM_ADDRESS = 16;
    case TELEGRAM_ADDRESS = 17;
    case SHOW_FALSE_APPOINTMENT_STATUS = 18;
    case SITE_FIRST_SECTION_TITLE = 19;
    case SITE_FIRST_SECTION_DESCRIPTION = 20;
    case SITE_SECEND_SECTION_TITLE = 21;
    case SITE_SECEND_SECTION_DESCRIPTION = 22;
    case APPOINTMENT_DETAIL_PAYMENT_DESCRIPTION_STATUS = 400;
    case APPOINTMENT_DETAIL_PAYMENT_DESCRIPTION_TEXT = 401;
    case APPOINTMENT_SHOW_FALSE_STATUS_DAYS = 402;
    case APPOINTMENT_GALLERY_TITLE = 403;
    case APPOINTMENT_GALLERY_BODY = 404;
    case APPOINTMENT_ONLINE_DESCRPTION = 405;
    case UI_NOW_SHOW_SEARCH_BAR = 406;
    case ENABLE_CITY_SEARCH = 407;
    case ENABLE_LATEST_DOCTORS = 408;
    case ENABLE_HOME_FAQ = 409;
    case ENABLE_MOST_VIEWED_SECTIONS = 410;
    case DISABLE_FOOTER_DISPLAY = 411;
    case SHOW_FLOATING_SOCIAL_ICONS = 412;
    case WHATSAPP_ADDRESS = 413;
    case ENABLE_DOCTOR_REGISTRATION = 414;
    case FOOTER_ENAMAD = 415;
    case FOOTER_SAMANDEHI = 416;
    case ACTIVE_HEADER = 417;
    case HEADER1_IMAGE = 418;
    case HEADER1_TITLE1 = 419;
    case HEADER1_TITLE2 = 427;
    case HEADER1_SHOW_BUTTONS = 420;
    case HEADER1_SHOW_BUTTON1 = 421;
    case HEADER1_SHOW_BUTTON2 = 422;
    case HEADER1_BUTTON_TITLE1 = 423;
    case HEADER1_BUTTON_TITLE2 = 424;
    case HEADER1_BUTTON_HREF1 = 425;
    case HEADER1_BUTTON_HREF2 = 426;
    case MOST_VIEWED_SECTIONS_ICONS_VIEW = 428;
    case ENABLE_DOCTORS_MENU = 430;
    case ENABLE_CONTACT_US_MENU = 431;
    case ALLOW_MULTIPLE_APP_FROM_ADMIN_PANEL = 432;
    case HOME_ALERT_STATUS = 433;
    case HOME_ALERT_TITLE = 434;
    case HOME_ALERT_DESCRIPTION = 435;
    case HEADER1_TITLE_COLOR = 436;
    case HEADER1_TITLE_NOT_SHOW_DESKTOP = 437;
    case HEADER1_TITLE_NOT_SHOW_MOBILE = 438;
    case HEADER2_MOBILE_BACKGROUND_IMAGE = 439;
    case DISABLE_ONLINE_APPOINTMENT = 440;
    case DISABLE_UI_FOR_VOIP_ONLY_APPOINTMENT = 441;
    case VOIP_APPOINTMENT_STATUS = 442;
    case VOIP_VOICE_RECORD_STATUS = 443;
        // favicon
    case FAVICON_16 = 444;
    case FAVICON_32 = 445;
    case FAVICON_APPLE_TOUCH = 446;
        // ABOUT US PAGE
    case ABOUT_US_FIRST_SECTION_TITLE = 23;
    case ABOUT_US_FIRST_SECTION_DESCRIPTION = 24;
    case ABOUT_US_SECEND_SECTION_TITLE = 25;
    case ABOUT_US_SECEND_SECTION_DESCRIPTION = 26;
    case ABOUT_US_SECEND_SECTION_IMAGE = 27;
    case ABOUT_US_THIRD_SECTION_TITLE = 28;
    case ABOUT_US_THIRD_SECTION_DESCRIPTION = 29;
    case ABOUT_US_THIRD_SECTION_IMAGE = 30;
    case ABOUT_US_FOURTH_SECTION_TITLE = 31;
    case ABOUT_US_FOURTH_SECTION_DESCRIPTION = 32;
    case ABOUT_US_FOURTH_SECTION_IMAGE = 33;

        //sms
    case SMS_SENDER = 79;
    case SMS_API_TOKEN = 60;
    case SMS_API_LOGIN_TEMPLATE = 61;
    case SMS_APPOINTMENT_RECEIVING_SUCCESSFUL = 62;
    case SMS_APPOINTMENT_WAITING_PAYMENT = 63;
    case SMS_APPOINTMENT_AFTER_PAYMENT = 64;
    case SMS_APPOINTMENT_REMOVAL_WHEN_NON_PAYMENT = 65;
    case SMS_APPOINTMENT_TIME_UPDATE = 66;
    case SMS_APPOINTMENT_CANCEL = 67;
    case SMS_APPOINTMENT_TO_DOCTOR = 68;
    case SMS_APPOINTMENT_TO_OPERATOR = 69;
    case SMS_APPROVED_MONITORING_APPOINTMENT = 70;
    case SMS_DIS_APPROVED_MONITORING_APPOINTMENT = 71;
    case SMS_FEEDBACK = 72;
    case SUPPORT_USER_ROLE = 73;
    case SMS_AFTER_REFUND = 74;
    case SMS_FOR_SEND_MESSAGE_IN_CHATS = 76;
    case SMS_SET_APP_MONITORING = 77;
    case CALL_LOGIN_TEMPLATE = 78;
    case SMS_PARSSMS_SENDER_NUMBER =  85;
    case SMS_PARSSMS_LOGIN_TEXT = 80;
    case SMS_PARSSMS_ADD_APPOINTMENT_TEXT = 81;
    case SMS_PARSSMS_EDIT_APPOINTMENT_TEXT = 82;
    case SMS_PARSSMS_CANCEL_APPOINTMENT_TEXT = 83;
    case SMS_PARSSMS_REMINDER_TEXT = 84;
    case SMS_PRRSSMS_MONITORING_APP = 86;
    case SMS_PARSSMS_MONITORING_APPROVED_APP = 87;
    case SMS_CUSTOM_LINK_TO_USER_TEMPLATE = 88;
    case SMS_PARSSMS_MONITORING_DIS_APPROVED_APP = 89;
    case SMS_CUSTOM_LINK_2_TO_USER_TEMPLATE = 90;
    case SMS_PRSSMS_APPOINTMENT_WAITING_PAYMENT = 91;
    case SMS_FARAZ_LINE_NUMBER = 92;
    case DONT_SEND_SMS_FOR_PAYMENT_LINK = 168;


        //payment
    case PAYMENT_PAYSTAR_TOKEN = 150;
    case PAYMENT_PAYSTAR_SIGN = 151;
    case PAYMENT_ZARINPAL_MERCHENID = 154;
    case PAYMENT_ZIBAL_MERCHENID = 159;
    case PAYMENT_RULES_AND_CONDITION_STATUS = 155;
    case PAYMENT_RULES_AND_CONDITION_DESCRIPTION = 156;
    case SECREYERY_SEND_LINK_FOR_APPOINTMENT = 157;
    case PAYMEN_ACTIVE_DRIVER = 158;
    case PAYMENT_PARSIAN_TOKEN = 161;
    case PAYMENT_SAMAN_TERMINAL_NUMBER = 162;
    case PAYMENT_SAMAN_TERMINAL_PASS = 163;
    case PAYMENT_SEP_TERMINAL_ID = 164;
    case PAYMENT_SADAD_MERCHANT_ID = 165;
    case PAYMENT_SADAD_TERMINAL_ID = 166;
    case PAYMENT_SADAD_KEY = 169;
    case GO_TO_PAYMENT_DIRECTLY = 167;



    case WEIGHT_CHART_DESCRIPTION_APP = 120;
    case VOIP_USERNAME = 160;
    case VOIP_PASSWORD = 170;
    case VOIP_SERVER_ADDRESS = 171;

        // api
    case ACTIVE_API = 180;
    case API_USERNAME = 181;
    case API_PASSWORD = 182;
        // contact us page
    case CONTACTUS_FIRST_SECTION_STATUS = 210;
    case CONTACTUS_FIRST_SECTION_TITLE = 211;
    case CONTACTUS_FIRST_SECTION_BODY = 212;
    case CONTACTUS_FORM_STATUS = 213;
    case CONTACTUS_FORM_ADDRESS = 214;
    case CONTACTUS_FORM_SUPPORT_EMAIL = 215;

        // onlineApp
    case ONILNE_SEND_ATUOMATIC_MESSAGE_STATUS = 350;
    case ONILNE_SEND_ATUOMATIC_MESSAGE_MESSAGE = 351;

        // application
    case APP_FULL_APPOINTMENT_HEADER = 352;
    case APP_FULL_APPOINTMENT_BODY = 353;

        // front menu
    case SHOW_ABOUT_US_MENU_BUTTON = 354;

        // registration
    case USER_REGISTER_NATIONAL_CODE_REQUIRED = 355;
    case USER_REGISTER_BIRTHDAY_REQUIRED = 358;
    case LOGIN_WITHOUT_OTP = 357;

        // jibi
    case ACTIVE_JIBIT = 356;

    // Automatic consultation SMS
    case CONSULT_SMS_PATIENT_FIRST_ACTIVE = 500;
    case CONSULT_SMS_PATIENT_FIRST_TEMPLATE = 501;
    case CONSULT_SMS_PATIENT_FIRST_MINUTES = 502;
    case CONSULT_SMS_PATIENT_SECOND_ACTIVE = 503;
    case CONSULT_SMS_PATIENT_SECOND_TEMPLATE = 504;
    case CONSULT_SMS_PATIENT_SECOND_MINUTES = 505;
    case CONSULT_SMS_PATIENT_FINAL_ACTIVE = 506;
    case CONSULT_SMS_PATIENT_FINAL_TEMPLATE = 507;
    case CONSULT_SMS_PATIENT_FINAL_MINUTES = 508;
    case CONSULT_SMS_PRACTITIONER_REMINDER_ACTIVE = 509;
    case CONSULT_SMS_PRACTITIONER_REMINDER_TEMPLATE = 510;
    case CONSULT_SMS_PRACTITIONER_REMINDER_MINUTES = 511;
    case CONSULT_SMS_PRACTITIONER_DAILY_ACTIVE = 512;
    case CONSULT_SMS_PRACTITIONER_DAILY_TEMPLATE = 513;
    case CONSULT_SMS_PRACTITIONER_DAILY_TIME = 514;
        // ساختار و ظاهر نوبت دهی
    case APPOINTMENT_MODE = 520;
    case USE_NEW_TEMPLATE = 521;
    case NEW_TPL_PRIMARY_DOCTOR = 530;

        // متن ها و دکمه های هدر اصلی (قالب جدید)
    case NEW_TPL_HERO_BADGE_TEXT = 531;
    case NEW_TPL_HERO_TITLE = 532;
    case NEW_TPL_HERO_SUBTITLE = 533;
    case NEW_TPL_HERO_DESCRIPTION = 534;
    case NEW_TPL_HERO_PRIMARY_BUTTON_TEXT = 535;
    case NEW_TPL_HERO_SECONDARY_BUTTON_TEXT = 536;
    case NEW_TPL_HERO_PHONE = 537;
    case NEW_TPL_DOCTOR_EDUCATION = 538;
    case NEW_TPL_DOCTOR_EXPERIENCE = 539;
    case NEW_TPL_PATIENTS_COUNT = 540;
    case NEW_TPL_DEVICES_DESCRIPTION = 541;
    // منسوخ: به FOOTER_ENAMAD منتقل شد؛ برای خوانده شدن ردیف های قدیمی دیتابیس نگه داشته شده است
    case NEW_TPL_FOOTER_ENAMAD = 543;

        // appointment management
    case DONT_SEND_SMS_WHEN_CANCEL_AND_DELETE_APPOINTMENT = 542;

        // تصاویر قالب جدید
    case NEW_TPL_HERO_IMAGE = 522;
    case NEW_TPL_DOCTOR_AVATAR = 523;
    case NEW_TPL_CLINIC_LOGO = 524;
    case NEW_TPL_ABOUT_IMAGE = 525;
    case NEW_TPL_TEAM_IMAGE = 526;
    case NEW_TPL_DEVICE_IMAGE = 527;
    case NEW_TPL_DEPARTMENT_IMAGE = 528;
    case NEW_TPL_BOOKING_BANNER_IMAGE = 529;
    case DISABLE_ABOUT_US_PAGE = 544;
    case DISABLE_CONTACT_US_PAGE = 545;



    public function isSupportCache(): bool
    {
        return match ($this) {
            default => false
        };
    }

    public function getName(): string
    {
        return match ($this) {
            //Website setting
            self::DISABLE_ABOUT_US_PAGE => 'غیرفعال کردن صفحه درباره ما',
            self::DISABLE_CONTACT_US_PAGE => 'غیرفعال کردن صفحه تماس با ما',
            self::SITE_LOGO_URL => 'آدرس لوگو',
            self::SITE_TITLE => 'عنوان سایت',
            self::APPOINTMENT_STATUS => 'فعال بودن نوبت دهی',
            self::APPOINTMENT_FOR_OTHERS_STATUS => 'امکان ثبت نوبت برای دیگران',
            self::APPOINTMENT_DESCRIPTION_STATUS => 'فعال بودن توضیحات در صفحه جزئیات نوبت',
            self::APPOINTMENT_DESCRIPTION => 'توضیحات مربوط به صفحه جزئیات نوبت',
            self::APPOINTMENT_CANCEL_DESCRIPTION => 'توضیحات مربوط به کنسلی نوبت',
            self::APPOINTMENT_USER_PERESENT_STATUS_REGISTRATION => 'فعال بودن ثبت حضور و یا عدم حضور مراجع',
            self::APPOINTMENT_DEADLINE_VIA_ADMIN => 'مدت زمان رزرو بودن نوبت برای پرداخت در زمانی که وضعیت نوبت در انتظار پرداخت میباشد و نوبت از طریق پنل ادمین ثبت شده باشد (ساعت)',
            self::APPOINTMENT_DEADLINE_VIA_USER => 'مدت زمان رزرو بودن نوبت برای پرداخت در زمانی که وضعیت نوبت در انتظار پرداخت میباشد و نوبت را مراجع دریافت کرده باشد(ساعت)',
            self::APPOINTMENT_SET_APPOINTMENT_WITH_DOCUMENT_NUMBER => 'ثبت نوبت با شماره پرونده در پنل منشی',
            self::SITE_SLIDER_TITLE => 'عنوان در ابتدای صفحه ای اصلی و بالای قسمت جست و جو',
            self::APPOINTMENT_DESCRIPTION_IN_CHECKOUT_PAGE_REFUND => 'توضیحات در صفحه قبل از تایید نوبت توس کاربر(checkout)',
            self::APPOINTMENT_MORE_THAT_ONE_PER_DAY => 'امکان رزرو بیشتر از یک نوبت در هر روز برای هر مراجع',
            self::FOOTER_DESCRIPTION => 'توضیحات در فورتر سایت',
            self::INSTAGRAM_ADDRESS => 'آدرس صفحه ی اینستاگرام شما: ',
            self::WHATSAPP_ADDRESS => 'آدرس صفحه ی واتس آپ شما: ',
            self::ENABLE_DOCTOR_REGISTRATION => 'فعال بودن ثبت نام پزشک: ',
            self::TELEGRAM_ADDRESS => 'آدرس تلگرام شما ',
            self::SHOW_FALSE_APPOINTMENT_STATUS => 'نمایش ساعت های پر شده در لیست ساعت ها به کاربران',
            self::SITE_FIRST_SECTION_TITLE => 'عنوان بخش اول در صفحه ی اصلی(عنوان پیشنهادی: ویزیت فوری)',
            self::SITE_FIRST_SECTION_DESCRIPTION => 'توضیح بخش اول در صفحه ی اصلی',
            self::SITE_SECEND_SECTION_TITLE => 'عنوان بخش درباره در صفحه اصلی',
            self::SITE_SECEND_SECTION_DESCRIPTION => 'متن بخش درباره در صفحه اصلی',
            self::APPOINTMENT_DETAIL_PAYMENT_DESCRIPTION_STATUS => ' وضعیت توضیحات در صفحه ی جزئیات نوبت که مربوط به پرداخت میباشد',
            self::APPOINTMENT_DETAIL_PAYMENT_DESCRIPTION_TEXT => 'متن توضیحات در صفحه ی جزئیات نوبت که مربوط به پرداخت میباشد ',
            self::APPOINTMENT_SHOW_FALSE_STATUS_DAYS => 'در قسمت دریافت نوبت ، روز هایی که تمامی نوبت آنها پر هست به کاربر نمایش دهد',
            self::APPOINTMENT_GALLERY_TITLE => 'تیتر نمایش گالری پزشک',
            self::FOOTER_ENAMAD => 'کد نماد اینماد',
            self::ACTIVE_HEADER => 'هدر فعال',
            self::HEADER1_IMAGE => 'عکس اصلی هدر',
            self::HEADER1_TITLE1 => 'تیتر اصلی هدر',
            self::HEADER1_TITLE2 => 'تیتر دوم هدر',
            self::HEADER1_TITLE_COLOR => 'رنگ متن تیتر ها',
            self::HEADER1_SHOW_BUTTONS => 'نمایش کلید ها',
            self::HEADER1_SHOW_BUTTON1 => 'نمایش کلید اول',
            self::HEADER1_BUTTON_TITLE1 => 'تیتر کلید اول',
            self::HEADER1_BUTTON_HREF1 => 'لینک کلید اول',
            self::HEADER1_SHOW_BUTTON2 => 'نمایش کلید دوم',
            self::HEADER1_BUTTON_TITLE2 => 'تیتر کلید دوم',
            self::HEADER1_BUTTON_HREF2 => 'لینک کلید دوم',
            self::HEADER1_TITLE_NOT_SHOW_DESKTOP => 'عدم نمایش عنوان هدر در دستگاه های دسکتاپ',
            self::HEADER1_TITLE_NOT_SHOW_MOBILE => ' عدم نمایش عنوان هدر در دستگاه های موبایل',
            self::HEADER2_MOBILE_BACKGROUND_IMAGE => 'عکس پس زمینه موبایل',
            self::DISABLE_ONLINE_APPOINTMENT => 'غیر فعال سازی نوبت آنلاین',
            self::DISABLE_UI_FOR_VOIP_ONLY_APPOINTMENT => 'غیر فعال سازی ui برای مراجعین ',
            self::APPOINTMENT_MODE => 'ساختار نوبت دهی سایت',
            self::USE_NEW_TEMPLATE => 'نوبت دهی با ظاهر جدید',
            self::NEW_TPL_PRIMARY_DOCTOR => 'پزشک اصلی نمایش داده شده در صفحه اول',
            self::NEW_TPL_HERO_BADGE_TEXT => 'متن نشان بالای عنوان (مثال: پذیرش امروز)',
            self::NEW_TPL_HERO_TITLE => 'عنوان اصلی صفحه',
            self::NEW_TPL_HERO_SUBTITLE => 'زیرعنوان معرفی پزشک',
            self::NEW_TPL_HERO_DESCRIPTION => 'توضیح بخش معرفی',
            self::NEW_TPL_HERO_PRIMARY_BUTTON_TEXT => 'متن دکمه اصلی هدر',
            self::NEW_TPL_HERO_SECONDARY_BUTTON_TEXT => 'متن دکمه دوم هدر (تماس)',
            self::NEW_TPL_HERO_PHONE => 'شماره تماس دکمه دوم هدر',
            self::NEW_TPL_DOCTOR_EDUCATION => 'تحصیلات و سوابق پزشک',
            self::NEW_TPL_DOCTOR_EXPERIENCE => 'تعداد سال سابقه پزشک',
            self::NEW_TPL_PATIENTS_COUNT => 'تعداد مراجعین پزشک',
            self::NEW_TPL_DEVICES_DESCRIPTION => 'توضیحات دستگاه‌ها و تجهیزات',
            self::NEW_TPL_HERO_IMAGE => 'تصویر اصلی صفحه اول (هدر قالب جدید)',
            self::NEW_TPL_DOCTOR_AVATAR => 'تصویر پزشک',
            self::NEW_TPL_CLINIC_LOGO => 'لوگوی کلینیک',
            self::NEW_TPL_ABOUT_IMAGE => 'تصویر بخش درباره ما',
            self::NEW_TPL_TEAM_IMAGE => 'تصویر تیم درمان',
            self::NEW_TPL_DEVICE_IMAGE => 'تصویر دستگاه ها و تجهیزات',
            self::NEW_TPL_DEPARTMENT_IMAGE => 'تصویر بخش های کلینیک',
            self::NEW_TPL_BOOKING_BANNER_IMAGE => 'تصویر بنر رزرو نوبت',
            self::VOIP_APPOINTMENT_STATUS => 'فعال سازی امکانات نوبت دهی تلفنی ',
            self::VOIP_VOICE_RECORD_STATUS => 'نمایش پیغام های ضبط شده در منو',
            self::FAVICON_16 => 'آیکون مرورگر (16x16)',
            self::FAVICON_32 => 'آیکون مرورگر (32x32)',
            self::FAVICON_APPLE_TOUCH => 'آیکون موبایل / Apple Touch (180x180)',


            self::FOOTER_SAMANDEHI => 'نماد سامان دهی (لینک کامل درج شود)',
            self::APPOINTMENT_GALLERY_BODY => 'متن نمایش گالری پزشک',
            self::APPOINTMENT_ONLINE_DESCRPTION => 'برای نوبت های آنلاین ، توضیحات قبل از دریافت نوبت',
            self::UI_NOW_SHOW_SEARCH_BAR => 'غیر بودن جست و جو در صفحه اصلی',
            self::ENABLE_CITY_SEARCH => 'فعال  بودن جست و جو بر اساس شهر',
            self::ENABLE_LATEST_DOCTORS => 'فعال بودن جدید ترین پزشکان صفحه اصلی',
            self::ENABLE_HOME_FAQ => 'فعال بودن سوالات متداول صفحه اصلی',
            self::ENABLE_MOST_VIEWED_SECTIONS => 'فعال بودن پربازدید ترین بخش ها',
            self::MOST_VIEWED_SECTIONS_ICONS_VIEW => 'نمایش بخش های صفحه اصلی به صورت تک صفحه و بدون اسلاید',
            self::DISABLE_FOOTER_DISPLAY => 'غیر فعال شدن فوتر',
            self::SHOW_FLOATING_SOCIAL_ICONS => 'نمایش ایکون های اینستاگرام و واتس اپ به صورت شناور',
            self::ALLOW_MULTIPLE_APP_FROM_ADMIN_PANEL => 'اجازه ثبت نوبت در پنل منشی، برای ساعت هایی که از قبل یک نوبت ثبت شده در آن ساعت وجود دارد',
            self::APPOINTMENT_SHOW_DESCRIPTION_IN_APP_LIST => 'نمایش توضیحات مربوط به نوبت در صفحه ی لیست نوبت ها',
            self::DONT_SEND_SMS_WHEN_CANCEL_AND_DELETE_APPOINTMENT => 'عدم ارسال پیامک هنگام کنسل و حذف کردن نوبت',
            self::SHOW_ABOUT_US_MENU_BUTTON => 'نمایش درباره ما در منو',
            self::HOME_ALERT_STATUS => 'فعال بودن هشدار صفحه اصلی',
            self::HOME_ALERT_TITLE => 'عنوان هشدار صفحه اصلی',
            self::HOME_ALERT_DESCRIPTION => 'متن هشدار صفحه اصلی',

            // SMS
            self::SMS_API_TOKEN => 'توکن API پیامک',
            self::DEFAULT_EXERCISE_STATUS => 'وضعیت برنامه بعد از تجویز',
            self::SUPPORT_USER_ROLE => 'گروه کاربری پشتیبانان',
            self::SMS_API_LOGIN_TEMPLATE => 'الگو پیامک ورود',
            self::WEIGHT_CHART_DESCRIPTION_APP => 'متن توضیح در صفحه ی مشاهده نمودار وزنی ',
            self::SMS_AFTER_REFUND => 'نام الگوی پیامکی، بعد از استرداد وجه',
            self::SMS_FOR_SEND_MESSAGE_IN_CHATS => 'نام الگوی پیامکی، بعد از پاسخ دادن به چت',
            self::SMS_SET_APP_MONITORING => 'در صورت فعال بودن پایش نوبت، پیامک ثبت نوبت',
            self::SMS_CUSTOM_LINK_TO_USER_TEMPLATE => 'نام الگوی پیامک ارسال لینک سفارشی به کاربران',
            self::SMS_CUSTOM_LINK_2_TO_USER_TEMPLATE => 'نام الگوی پیامک لینک سفارشی ۲ به کاربران',
            self::SMS_SENDER => 'پنل ارسال کننده ی پیامک',
            self::SMS_FARAZ_LINE_NUMBER => 'شماره ارسال کننده پیامک',

            //payment
            self::PAYMENT_PAYSTAR_TOKEN => 'کد درگاه پرداخت پی استار',
            self::PAYMENT_PAYSTAR_SIGN => 'امضا درگاه پی استار',
            self::PAYMENT_ZARINPAL_MERCHENID => 'مرچنت آیدی درگاه زرین پال',
            self::PAYMENT_ZIBAL_MERCHENID => 'مرچنت آیدی درگاه زیبال',
            self::PAYMENT_RULES_AND_CONDITION_STATUS => 'فعال سازی شرایط و قوانین پرداخت',
            self::PAYMENT_RULES_AND_CONDITION_DESCRIPTION => 'شرایط و قوانین مربوط به پرداخت',
            self::SECREYERY_SEND_LINK_FOR_APPOINTMENT => 'امکان ارسال لینک پرداخت نوبت به کاربر توسط منشی',
            self::PAYMEN_ACTIVE_DRIVER => 'درگاه فعال',
            self::PAYMENT_PARSIAN_TOKEN => 'کد PIN Code دریافتی از بانک پارسیان',
            self::PAYMENT_SAMAN_TERMINAL_NUMBER => 'شماره ترمینال سامان(MID)',
            self::PAYMENT_SAMAN_TERMINAL_PASS => 'رمز ترمینال سامان',
            self::PAYMENT_SEP_TERMINAL_ID => 'شماره ترمینال سپ',
            self::PAYMENT_SADAD_MERCHANT_ID => 'شماره پذیرنده سداد (Merchant ID)',
            self::PAYMENT_SADAD_TERMINAL_ID => 'شماره ترمینال سداد (Terminal ID)',
            self::PAYMENT_SADAD_KEY => 'کلید ترمینال سداد (Terminal Key)',
            self::GO_TO_PAYMENT_DIRECTLY => 'انتقال مستقیم به درگاه بعد از انتخاب گزینه تایید نوبت',

            // headers
            self::ENABLE_DOCTORS_MENU => 'فعال بودن لیست پزشکان در منو',
            self::ENABLE_CONTACT_US_MENU => 'فعال بودن  ارتباط با ما در منو',
            // sms
            self::SMS_APPOINTMENT_RECEIVING_SUCCESSFUL => 'پیامک به کاربر پس از دریافت نوبت موفق',
            self::SMS_APPOINTMENT_WAITING_PAYMENT => 'پیامک به کاربر در صورتی که پرداخت فعال باشد و نوبت برای کاربر ثبت شود (نوبتی که نیاز به پرداخت دارد)',
            self::SMS_APPOINTMENT_AFTER_PAYMENT => 'پیامک به کاربر پس از پرداخت موفق هزینه',
            self::SMS_APPOINTMENT_REMOVAL_WHEN_NON_PAYMENT => 'پیامک به کاربر در صورتی که پرداخت نکند و نوبت وی حذف شود',
            self::SMS_APPOINTMENT_TIME_UPDATE => 'پیامک به کاربر پس از ویرایش زمان نوبت',
            self::SMS_APPOINTMENT_CANCEL => 'پیامک به کاربر پس از کنسل شدن نوبت',
            self::SMS_APPOINTMENT_TO_DOCTOR => 'پیامک به پزشک بعد از دریافت نوبت توسط هر کاربر',
            self::SMS_APPOINTMENT_TO_OPERATOR => 'پیامک به اپراتور پس از دریافت هر نوبت',
            self::SMS_APPROVED_MONITORING_APPOINTMENT => 'پیامک به کاربر بعد از تایید نوبت در  پایش نوبت',
            self::SMS_DIS_APPROVED_MONITORING_APPOINTMENT => 'پیامک به کاربر بعد از عدم تایید نوبت در  پایش نوبت',
            self::SMS_FEEDBACK => 'پیامک ارسال نظر سنجی به کاربر، بعد از ثبت حضور کاربر',
            self::CALL_LOGIN_TEMPLATE => 'الگوی تماس برای ورود کاربر',
            self::DONT_SEND_SMS_FOR_PAYMENT_LINK => 'غیر فعال سازی ارسال پیامک در زمانی که پرداخت فعال است و مراجعین نوبت در انتظار پرداخت دریافت میکنند',

            // PARS SMS
            self::SMS_PARSSMS_LOGIN_TEXT => 'متن پیامک ورود',
            self::SMS_PARSSMS_ADD_APPOINTMENT_TEXT => 'متن پیامک بعد از دریافت نوبت موفق',
            self::SMS_PARSSMS_EDIT_APPOINTMENT_TEXT => 'متن پیامک ارسالی بعد از ویرایش نوبت',
            self::SMS_PARSSMS_CANCEL_APPOINTMENT_TEXT => 'متن پیامک ارسالی بعد از کنسل کردن نوبت',
            self::SMS_PARSSMS_REMINDER_TEXT => 'متن پیامک ارسالی برای یادآوری نوبت',
            self::SMS_PARSSMS_SENDER_NUMBER => 'شماره ارسال پیامک در پنل',
            self::SMS_PRRSSMS_MONITORING_APP => 'متن نوبت های در انتظار پایش',
            self::SMS_PARSSMS_MONITORING_APPROVED_APP => 'متن پیامک بعد از تایید نوبت های پایش نوبت',
            self::SMS_PARSSMS_MONITORING_DIS_APPROVED_APP => 'متن پیامک بعد از رد نوبت های پایش نوبت',
            self::SMS_PRSSMS_APPOINTMENT_WAITING_PAYMENT => 'متن پیامک در انتظار پرداخت',

            // voip
            self::VOIP_USERNAME => 'نام کاربری برای API ',
            self::VOIP_PASSWORD => 'کلمه عبور برای API ',
            self::VOIP_SERVER_ADDRESS => 'آدرس سرور ویپ',


            // api
            self::ACTIVE_API => 'فعال سازی API',
            self::API_USERNAME => 'نام کاربری api',
            self::API_PASSWORD => ' کلمه عبور api',

            //contact us
            self::CONTACTUS_FIRST_SECTION_STATUS => 'فعال سازی بخش اول در صفحه تماس با ما  ',
            self::CONTACTUS_FIRST_SECTION_TITLE => 'عنوان در بخش اول در صفحه ی تماس با ما   ',
            self::CONTACTUS_FIRST_SECTION_BODY => 'متن اصلی در بخش اول در صفحه ی تماس با ما   ',
            self::CONTACTUS_FORM_STATUS => 'فعال بودن فرم ارسال پیام ',
            self::CONTACTUS_FORM_ADDRESS => 'آدرس نمایشی در صفحه ی تماس با ما ',
            self::CONTACTUS_FORM_SUPPORT_EMAIL => 'ایمیل نمایشی برای ارتباط با پشتیبانی ',

            // about us
            self::ABOUT_US_FIRST_SECTION_TITLE => 'عنوان بخش اول',
            self::ABOUT_US_FIRST_SECTION_DESCRIPTION => 'توضیحات بخش اول',
            self::ABOUT_US_SECEND_SECTION_TITLE => 'عنوان بخش دوم',
            self::ABOUT_US_SECEND_SECTION_DESCRIPTION => 'توضیحات بخش دوم',
            self::ABOUT_US_SECEND_SECTION_IMAGE => 'تصویر بخش دوم',
            self::ABOUT_US_THIRD_SECTION_TITLE => 'عنوان بخش سوم',
            self::ABOUT_US_THIRD_SECTION_DESCRIPTION => 'توضیحات بخش سوم',
            self::ABOUT_US_THIRD_SECTION_IMAGE => 'تصویر بخش سوم',
            self::ABOUT_US_FOURTH_SECTION_TITLE => 'عنوان بخش چهارم',
            self::ABOUT_US_FOURTH_SECTION_DESCRIPTION => 'توضیحات بخش چهارم',
            self::ABOUT_US_FOURTH_SECTION_IMAGE => 'تصویر بخش چهارم',


            // ONLINE APP
            self::ONILNE_SEND_ATUOMATIC_MESSAGE_STATUS => 'ارسال پیام خودکار بعد از ثبت نوبت',
            self::ONILNE_SEND_ATUOMATIC_MESSAGE_MESSAGE => 'متن پیام',

            // APPLICATION
            self::APP_FULL_APPOINTMENT_HEADER => 'تیتر برای زمانی که نوبت های پزشک پر هست',
            self::APP_FULL_APPOINTMENT_BODY => 'متن برای زمانی که نوبت های پزشک پر هست',

            //REGISTRATION
            self::USER_REGISTER_NATIONAL_CODE_REQUIRED => 'الزامی بودن وارد کردن کد ملی در هنگام ثبت نام',
            self::USER_REGISTER_BIRTHDAY_REQUIRED => 'الزامی بودن وارد کردن تاریخ تولد در هنگام ثبت نام',
            self::LOGIN_WITHOUT_OTP => 'ورود بدون تایید شماره موبایل',

            //JIBIT
            self::ACTIVE_JIBIT => 'فعال سازی اعتبار جیبیت',
            self::CONSULT_SMS_PATIENT_FIRST_ACTIVE => 'فعال‌بودن یادآوری اول مراجع',
            self::CONSULT_SMS_PATIENT_FIRST_TEMPLATE => 'نام قالب یادآوری اول مشاوره',
            self::CONSULT_SMS_PATIENT_FIRST_MINUTES => 'فاصله ارسال یادآوری اول (دقیقه قبل)',
            self::CONSULT_SMS_PATIENT_SECOND_ACTIVE => 'فعال‌بودن یادآوری دوم مراجع',
            self::CONSULT_SMS_PATIENT_SECOND_TEMPLATE => 'نام قالب یادآوری دوم مشاوره',
            self::CONSULT_SMS_PATIENT_SECOND_MINUTES => 'فاصله ارسال یادآوری دوم (دقیقه قبل)',
            self::CONSULT_SMS_PATIENT_FINAL_ACTIVE => 'فعال‌بودن یادآوری نهایی مراجع',
            self::CONSULT_SMS_PATIENT_FINAL_TEMPLATE => 'نام قالب یادآوری نهایی مشاوره',
            self::CONSULT_SMS_PATIENT_FINAL_MINUTES => 'فاصله ارسال یادآوری نهایی (دقیقه قبل)',
            self::CONSULT_SMS_PRACTITIONER_REMINDER_ACTIVE => 'فعال‌بودن یادآوری نوبت مشاور',
            self::CONSULT_SMS_PRACTITIONER_REMINDER_TEMPLATE => 'نام قالب یادآوری نزدیک‌شدن نوبت مشاور',
            self::CONSULT_SMS_PRACTITIONER_REMINDER_MINUTES => 'فاصله ارسال یادآوری مشاور (دقیقه قبل)',
            self::CONSULT_SMS_PRACTITIONER_DAILY_ACTIVE => 'فعال‌بودن پیامک برنامه فردای مشاوران',
            self::CONSULT_SMS_PRACTITIONER_DAILY_TEMPLATE => 'نام قالب برنامه فردا (یک پارامتر)',
            self::CONSULT_SMS_PRACTITIONER_DAILY_TIME => 'ساعت ارسال برنامه فردا',

            default => ''
        };
    }

    public function getDescription()
    {
        return match ($this) {
            self::DISABLE_ABOUT_US_PAGE, self::DISABLE_CONTACT_US_PAGE => 'با فعال کردن این گزینه، دسترسی به صفحه بسته و لینک آن از منوها و فوتر سایت حذف می‌شود.',
            self::SMS_APPOINTMENT_RECEIVING_SUCCESSFUL, self::SMS_APPOINTMENT_WAITING_PAYMENT, self::SMS_APPOINTMENT_AFTER_PAYMENT => 'پارامتر ها به ترتیب به شکل زیر باشد:
            <br />  ۱ = نام کاربر
             <br/> ۲ = نام خانوادگی کاربر
             <br/> ۳ = نام پزشک
             <br/> ۴ = نام بخش
             <br/> ۵ = تاریخ نوبت
             <br/> ۶ = ساعت نوبت
             <br/> ۷ = لینک جزئیات
             <br/> ۸ = شماره پیگیری
             <br/> 9 = آیدی
             ',
            self::SMS_APPROVED_MONITORING_APPOINTMENT => 'در صورت فعال بودن پایش نوبت ، و تغییر وضعیت نوبت به در انتظار پرداخت(تایید نوبت) این پیامک برای کاربر ارسال میشود',
            self::SITE_LOGO_URL => 'لوگوی سایت؛ در هدر و فوتر سایت و در سربرگ صفحه‌های اپ نمایش داده میشود.',
            self::SITE_TITLE => 'نام نمایشی سایت؛ در عنوان تب مرورگر، متای صفحات، و به عنوان مقدار پیش فرض در پیامک ها و توضیحات پرداخت استفاده میشود.',
            self::SITE_SLIDER_TITLE => 'زیرعنوانی که بالای قسمت جست و جوی صفحه اصلی نمایش داده میشود.',
            self::FOOTER_DESCRIPTION => 'متن توضیحات سایت که در فوتر نمایش داده میشود.',
            self::INSTAGRAM_ADDRESS => 'آدرس باید به این صورت وارد شد https://www.instagram.com/shemiranweb/',
            self::WHATSAPP_ADDRESS => 'آدرس باید به این صورت وارد شد https://wa.me/090000000',
            self::TELEGRAM_ADDRESS => 'آدرس کامل صفحه یا آیدی تلگرام؛ در فوتر سایت به صورت لینک نمایش داده میشود.',
            self::DISABLE_FOOTER_DISPLAY => 'در صورت فعال بودن، فوتر سایت به طور کامل مخفی میشود.',
            self::FOOTER_ENAMAD => 'کد کامل اینماد را همانطور که از سایت اینماد دریافت کرده‌اید (شامل تگ a و تصویر) وارد کنید؛ در فوتر همهٔ قالب‌ها نمایش داده میشود. در صورت خالی بودن، نمادی نمایش داده نمیشود.',
            self::APPOINTMENT_SHOW_DESCRIPTION_IN_APP_LIST => 'نمایش توضیحات نوبت در لیست نوبت های پنل ادمین/منشی؛ روی سایت عمومی تاثیری ندارد.',
            self::DONT_SEND_SMS_WHEN_CANCEL_AND_DELETE_APPOINTMENT => 'در صورت فعال بودن، انتخاب گزینهٔ «کنسل و حذف کردن» نوبت پیامک کنسلی برای مراجع ارسال نمی‌کند.',
            self::SMS_SENDER => 'دیفالت بر روی shsms میباشد',
            self::SMS_PARSSMS_LOGIN_TEXT => 'شامل یک پارامتر که کد ارسالی است میباشد.',
            self::PAYMENT_PARSIAN_TOKEN => '<span class="my-3"></span>',
            self::PAYMENT_SAMAN_TERMINAL_PASS => '<span class="my-3"></span>',
            self::PAYMENT_SADAD_KEY => 'کلید ترمینال (Base64) که از بانک ملی دریافت شده است.',
            self::ACTIVE_JIBIT => 'در حال توسعه...',
            self::LOGIN_WITHOUT_OTP => 'اخطار امنیتی: با فعال کردن این ویژگی، هر شخصی میتواند با هر شماره ای وارد سیستم شده و نوبت های مربوط به هر شماره را مشاهده کند!!!!!',
            self::SMS_FARAZ_LINE_NUMBER => 'الزامی برای ارسال توسط فراز و آیپی پنل',
            self::SMS_PARSSMS_ADD_APPOINTMENT_TEXT => 'پارامتر های قابل قرار گیری: <br />  ۱ = نام کاربر
             <br/> ۲ = نام خانوادگی کاربر
             <br/> ۳ = نام پزشک
             <br/> ۴ = نام بخش
             <br/> ۵ = تاریخ نوبت
             <br/> ۶ = ساعت نوبت
             <br/> ۷ = لینک جزئیات
             <br/> ۸ = شماره پیگیری.',
            self::SMS_CUSTOM_LINK_TO_USER_TEMPLATE => 'پارامتر الگو: <br /> ۱ = عنوان سایت',
            self::SMS_CUSTOM_LINK_2_TO_USER_TEMPLATE => 'پارامتر الگو: <br /> ۱ = عنوان سایت',
            self::APPOINTMENT_MODE => 'ساختار سایت را مشخص میکند. بر اساس این مقدار، صفحه اصلی و تصاویر مورد نیاز تغییر میکنند.',
            self::USE_NEW_TEMPLATE => 'در صورت فعال بودن، سایت با قالب جدید نمایش داده میشود و تصاویر همین بخش استفاده میشوند. در صورت غیر فعال بودن (حالت پیش فرض)، قالب قدیم و «تنظیمات هدر» فعال میماند.',
            self::NEW_TPL_PRIMARY_DOCTOR => 'در حالت «تک پزشک»، وقتی بیش از یک پزشک در سیستم ثبت شده باشد، این گزینه مشخص میکند کدام پزشک و خدمات او در صفحه اصلی نمایش داده شود.',
            self::NEW_TPL_HERO_BADGE_TEXT => 'در صورت خالی بودن، این نشان نمایش داده نمیشود.',
            self::NEW_TPL_HERO_TITLE => 'در حالت‌های تک‌پزشک، اگر خالی باشد نام پزشک اصلی نمایش داده می‌شود؛ در حالت کلینیک عنوان پیش‌فرض نمایش داده می‌شود.',
            self::NEW_TPL_HERO_SUBTITLE => 'در صورت خالی بودن، تخصص پزشک اصلی نمایش داده میشود.',
            self::NEW_TPL_HERO_DESCRIPTION => 'در صورت خالی بودن، بیوگرافی پزشک اصلی نمایش داده میشود.',
            self::NEW_TPL_DOCTOR_EDUCATION => 'هر سابقه را در یک خط و به صورت «سال | عنوان سابقه یا مدرک» وارد کنید. مثال: ۱۳۹۲ | فلوشیپ اکوکاردیوگرافی — مرکز قلب تهران',
            self::NEW_TPL_DOCTOR_EXPERIENCE => 'فقط تعداد سال سابقه را وارد کنید؛ مثال: ۱۶',
            self::NEW_TPL_PATIENTS_COUNT => 'عدد یا متن نمایشی را وارد کنید؛ مثال: ۹٫۴ هزار',
            self::NEW_TPL_DEVICES_DESCRIPTION => 'متنی که کنار تصویر دستگاه‌ها در صفحهٔ اصلی نمایش داده می‌شود.',
            self::DISABLE_UI_FOR_VOIP_ONLY_APPOINTMENT => 'عدم نمایش صفحات سایت ، برای نوبت دهی هایی که فقط تلفنی میباشند',
            self::VOIP_APPOINTMENT_STATUS => 'نمایش تماس های ورودی در منو',
            self::VOIP_VOICE_RECORD_STATUS => 'نمایش پیغام های ضبط شده در منو',
            self::FAVICON_16 => 'فایل png یا ico با ابعاد ۱۶ در ۱۶ پیکسل. در صورت خالی بودن، آیکون پیش‌فرض نمایش داده می‌شود.',
            self::FAVICON_32 => 'فایل png یا ico با ابعاد ۳۲ در ۳۲ پیکسل. در صورت خالی بودن، آیکون پیش‌فرض نمایش داده می‌شود.',
            self::FAVICON_APPLE_TOUCH => 'فایل png با ابعاد ۱۸۰ در ۱۸۰ پیکسل برای افزودن سایت به صفحه اصلی موبایل.',
            self::CONSULT_SMS_PATIENT_FIRST_TEMPLATE, self::CONSULT_SMS_PATIENT_FIRST_MINUTES => 'این پیامک سه ساعت قبل از زمان شروع مشاوره برای مراجع ارسال می‌شود.',
            self::CONSULT_SMS_PATIENT_SECOND_TEMPLATE, self::CONSULT_SMS_PATIENT_SECOND_MINUTES => 'این پیامک یک ساعت قبل از زمان شروع مشاوره برای مراجع ارسال می‌شود.',
            self::CONSULT_SMS_PATIENT_FINAL_TEMPLATE, self::CONSULT_SMS_PATIENT_FINAL_MINUTES => 'این پیامک پانزده دقیقه قبل از زمان شروع مشاوره برای مراجع ارسال می‌شود.',
            self::CONSULT_SMS_PRACTITIONER_REMINDER_TEMPLATE, self::CONSULT_SMS_PRACTITIONER_REMINDER_MINUTES => 'این پیامک پانزده دقیقه قبل از شروع هر نوبت برای مشاور ارسال می‌شود.',
            self::CONSULT_SMS_PRACTITIONER_DAILY_TEMPLATE => 'قالب پنل پیامک باید فقط یک پارامتر داشته باشد؛ متن فشرده تعداد و ساعت/نام مراجعین فردا در پارامتر اول قرار می‌گیرد.',
            self::CONSULT_SMS_PRACTITIONER_DAILY_TIME => 'هر شب در این ساعت فقط برای مشاوران فعال‌شده‌ای که فردا نوبت دارند ارسال می‌شود. مقدار پیشنهادی: 23:00',
            default => ''
        };
    }

    public function uiDisabled(): bool
    {
        if (disableUi()) {
            return match ($this) {
                self::SITE_TITLE => true,
                self::SITE_SLIDER_TITLE => true,
                self::FOOTER_DESCRIPTION => true,
                self::SITE_FIRST_SECTION_TITLE => true,
                self::SITE_FIRST_SECTION_DESCRIPTION => true,
                self::SITE_SECEND_SECTION_TITLE => true,
                self::SITE_SECEND_SECTION_DESCRIPTION => true,
                default => false
            };
        }
        return false;
    }
    public function deactiveFeature(): bool
    {
        return match ($this) {
            self::ACTIVE_JIBIT => true,
            default => false,
        };
    }
    public function render(): string
    {
        return $this->getType()->component($this->value);
    }

    public function getType(): SettingTypeEnum
    {
        return match ($this) {
            self::SITE_LOGO_URL, self::HEADER1_IMAGE, self::HEADER2_MOBILE_BACKGROUND_IMAGE => SettingTypeEnum::IMAGE,
            self::FAVICON_16, self::FAVICON_32, self::FAVICON_APPLE_TOUCH => SettingTypeEnum::IMAGE,
            self::APPOINTMENT_MODE => SettingTypeEnum::SELECT,
            self::USE_NEW_TEMPLATE, self::DISABLE_ABOUT_US_PAGE, self::DISABLE_CONTACT_US_PAGE => SettingTypeEnum::CHECK,
            self::NEW_TPL_PRIMARY_DOCTOR => SettingTypeEnum::SELECT,
            self::NEW_TPL_HERO_DESCRIPTION, self::NEW_TPL_DOCTOR_EDUCATION,
            self::NEW_TPL_DEVICES_DESCRIPTION => SettingTypeEnum::TEXTAREA,
            self::NEW_TPL_HERO_IMAGE, self::NEW_TPL_DOCTOR_AVATAR, self::NEW_TPL_CLINIC_LOGO,
            self::NEW_TPL_ABOUT_IMAGE, self::NEW_TPL_TEAM_IMAGE, self::NEW_TPL_DEVICE_IMAGE,
            self::NEW_TPL_DEPARTMENT_IMAGE, self::NEW_TPL_BOOKING_BANNER_IMAGE => SettingTypeEnum::IMAGE,
            self::DEFAULT_EXERCISE_STATUS => SettingTypeEnum::SELECT,
            self::HEADER1_TITLE_COLOR     => SettingTypeEnum::SELECT,
            self::SMS_SENDER => SettingTypeEnum::SELECT,
            self::PAYMEN_ACTIVE_DRIVER => SettingTypeEnum::SELECT,
            self::APPOINTMENT_MORE_THAT_ONE_PER_DAY, self::HEADER1_SHOW_BUTTONS, self::HEADER1_SHOW_BUTTON1, self::HEADER1_SHOW_BUTTON2, self::ENABLE_DOCTORS_MENU, self::ENABLE_CONTACT_US_MENU, self::DISABLE_ONLINE_APPOINTMENT, self::DISABLE_UI_FOR_VOIP_ONLY_APPOINTMENT, self::VOIP_APPOINTMENT_STATUS, self::VOIP_VOICE_RECORD_STATUS => SettingTypeEnum::CHECK,
            self::HOME_ALERT_STATUS => SettingTypeEnum::CHECK,
            self::APPOINTMENT_SHOW_FALSE_STATUS_DAYS => SettingTypeEnum::CHECK,
            self::APPOINTMENT_DETAIL_PAYMENT_DESCRIPTION_STATUS => SettingTypeEnum::CHECK,
            self::ONILNE_SEND_ATUOMATIC_MESSAGE_STATUS => SettingTypeEnum::CHECK,
            self::APPOINTMENT_SET_APPOINTMENT_WITH_DOCUMENT_NUMBER => SettingTypeEnum::CHECK,
            self::SHOW_FALSE_APPOINTMENT_STATUS => SettingTypeEnum::CHECK,
            self::APPOINTMENT_FOR_OTHERS_STATUS => SettingTypeEnum::CHECK,
            self::APPOINTMENT_DESCRIPTION_STATUS => SettingTypeEnum::CHECK,
            self::SECREYERY_SEND_LINK_FOR_APPOINTMENT => SettingTypeEnum::CHECK,
            self::HEADER1_TITLE_NOT_SHOW_DESKTOP, self::HEADER1_TITLE_NOT_SHOW_MOBILE => SettingTypeEnum::CHECK,
            self::APPOINTMENT_STATUS => SettingTypeEnum::CHECK,
            self::ACTIVE_JIBIT => SettingTypeEnum::CHECK,
            self::PAYMENT_RULES_AND_CONDITION_STATUS => SettingTypeEnum::CHECK,
            self::APPOINTMENT_USER_PERESENT_STATUS_REGISTRATION => SettingTypeEnum::CHECK,
            self::SUPPORT_USER_ROLE, self::ACTIVE_HEADER => SettingTypeEnum::SELECT,
            self::WEIGHT_CHART_DESCRIPTION_APP => SettingTypeEnum::TEXTAREA,
            self::APPOINTMENT_DESCRIPTION => SettingTypeEnum::TEXTAREA,
            self::APPOINTMENT_CANCEL_DESCRIPTION => SettingTypeEnum::TEXTAREA,
            self::PAYMENT_RULES_AND_CONDITION_DESCRIPTION => SettingTypeEnum::TEXTAREA,
            self::APPOINTMENT_DESCRIPTION_IN_CHECKOUT_PAGE_REFUND => SettingTypeEnum::TEXTAREA,

            self::CONTACTUS_FIRST_SECTION_STATUS => SettingTypeEnum::CHECK,
            self::APPOINTMENT_SHOW_DESCRIPTION_IN_APP_LIST => SettingTypeEnum::CHECK,
            self::ALLOW_MULTIPLE_APP_FROM_ADMIN_PANEL => SettingTypeEnum::CHECK,
            self::CONTACTUS_FIRST_SECTION_BODY => SettingTypeEnum::TEXTAREA,
            self::SITE_FIRST_SECTION_DESCRIPTION => SettingTypeEnum::TEXTAREA,
            self::SITE_SECEND_SECTION_DESCRIPTION => SettingTypeEnum::TEXTAREA,
            self::CONTACTUS_FORM_STATUS => SettingTypeEnum::CHECK,
            self::SHOW_ABOUT_US_MENU_BUTTON => SettingTypeEnum::CHECK,
            self::CONTACTUS_FORM_ADDRESS => SettingTypeEnum::TEXTAREA,
            self::FOOTER_DESCRIPTION => SettingTypeEnum::TEXTAREA,
            self::APPOINTMENT_DETAIL_PAYMENT_DESCRIPTION_TEXT => SettingTypeEnum::TEXTAREA,
            self::HOME_ALERT_DESCRIPTION => SettingTypeEnum::TEXTAREA,

            self::ABOUT_US_SECEND_SECTION_IMAGE, self::ABOUT_US_THIRD_SECTION_IMAGE, self::ABOUT_US_FOURTH_SECTION_IMAGE => SettingTypeEnum::IMAGE,

            self::SMS_PRRSSMS_MONITORING_APP, self::SMS_PARSSMS_MONITORING_APPROVED_APP, self::SMS_PARSSMS_MONITORING_DIS_APPROVED_APP => SettingTypeEnum::TEXTAREA,
            self::SMS_PRSSMS_APPOINTMENT_WAITING_PAYMENT => SettingTypeEnum::TEXTAREA,
            self::ONILNE_SEND_ATUOMATIC_MESSAGE_MESSAGE => SettingTypeEnum::TEXTAREA,
            self::ABOUT_US_FIRST_SECTION_DESCRIPTION => SettingTypeEnum::TEXTAREA,
            self::ABOUT_US_SECEND_SECTION_DESCRIPTION => SettingTypeEnum::TEXTAREA,
            self::ABOUT_US_THIRD_SECTION_DESCRIPTION => SettingTypeEnum::TEXTAREA,
            self::ABOUT_US_FOURTH_SECTION_DESCRIPTION => SettingTypeEnum::TEXTAREA,
            self::APP_FULL_APPOINTMENT_BODY => SettingTypeEnum::TEXTAREA,
            self::APPOINTMENT_GALLERY_BODY, self::FOOTER_ENAMAD,  self::FOOTER_SAMANDEHI => SettingTypeEnum::TEXTAREA,
            self::SMS_PARSSMS_LOGIN_TEXT, self::SMS_PARSSMS_EDIT_APPOINTMENT_TEXT, self::SMS_PARSSMS_ADD_APPOINTMENT_TEXT, self::SMS_PARSSMS_CANCEL_APPOINTMENT_TEXT, self::SMS_PARSSMS_REMINDER_TEXT => SettingTypeEnum::TEXTAREA,
            self::APPOINTMENT_ONLINE_DESCRPTION => SettingTypeEnum::TEXTAREA,
            self::UI_NOW_SHOW_SEARCH_BAR, self::ACTIVE_API, self::ENABLE_CITY_SEARCH, self::ENABLE_LATEST_DOCTORS, self::ENABLE_HOME_FAQ, self::MOST_VIEWED_SECTIONS_ICONS_VIEW, self::ENABLE_MOST_VIEWED_SECTIONS, self::ENABLE_DOCTOR_REGISTRATION, self::SHOW_FLOATING_SOCIAL_ICONS, self::DISABLE_FOOTER_DISPLAY => SettingTypeEnum::CHECK,
            self::USER_REGISTER_NATIONAL_CODE_REQUIRED => SettingTypeEnum::CHECK,
            self::USER_REGISTER_BIRTHDAY_REQUIRED => SettingTypeEnum::CHECK,
            self::LOGIN_WITHOUT_OTP => SettingTypeEnum::CHECK,
            self::GO_TO_PAYMENT_DIRECTLY => SettingTypeEnum::CHECK,
            self::DONT_SEND_SMS_FOR_PAYMENT_LINK => SettingTypeEnum::CHECK,
            self::CONSULT_SMS_PATIENT_FIRST_ACTIVE, self::CONSULT_SMS_PATIENT_SECOND_ACTIVE, self::CONSULT_SMS_PATIENT_FINAL_ACTIVE, self::CONSULT_SMS_PRACTITIONER_REMINDER_ACTIVE, self::CONSULT_SMS_PRACTITIONER_DAILY_ACTIVE => SettingTypeEnum::CHECK,
            self::DONT_SEND_SMS_WHEN_CANCEL_AND_DELETE_APPOINTMENT => SettingTypeEnum::CHECK,
            default => SettingTypeEnum::TEXT
        };
    }

    public function separatorTitle()
    {
        return match ($this) {
            self::SMS_SENDER => 'تنظیمات ارسال کننده پیامک',
            self::SMS_API_LOGIN_TEMPLATE => 'ورود و ثبت نوبت',
            self::SMS_APPOINTMENT_WAITING_PAYMENT => 'پیامک های مربوط به پرداخت',
            self::SMS_SET_APP_MONITORING => 'پایش نوبت',
            self::SMS_APPOINTMENT_TO_DOCTOR => 'اطلاع رسانی به اپراتور و پزشک',
            self::APPOINTMENT_STATUS => 'تنظیمات عمومی',
            self::SHOW_FALSE_APPOINTMENT_STATUS => 'نمایش نوبت‌ها',
            self::APPOINTMENT_SET_APPOINTMENT_WITH_DOCUMENT_NUMBER => 'ثبت و مدیریت نوبت در پنل',
            self::DONT_SEND_SMS_WHEN_CANCEL_AND_DELETE_APPOINTMENT => 'کنسل و حذف نوبت',
            self::SECREYERY_SEND_LINK_FOR_APPOINTMENT => 'پرداخت و رزرو نوبت',
            self::APPOINTMENT_DESCRIPTION_STATUS => 'صفحه جزئیات نوبت',
            self::PAYMENT_PAYSTAR_TOKEN => 'درگاه پی استار',
            self::PAYMENT_ZARINPAL_MERCHENID => 'درگاه زرین پال',
            self::PAYMENT_ZIBAL_MERCHENID => 'درگاه زیبال',
            self::PAYMENT_PARSIAN_TOKEN => 'درگاه پارسیان',
            self::PAYMENT_SAMAN_TERMINAL_NUMBER => 'درگاه سامان',
            self::PAYMENT_SEP_TERMINAL_ID => 'درگاه سپ(درگاه سامان کیش)',
            self::PAYMENT_SADAD_MERCHANT_ID => 'درگاه سداد (بانک ملی)',
            self::PAYMENT_RULES_AND_CONDITION_STATUS => 'شرایط و قوانین پرداخت',
            self::LOGIN_WITHOUT_OTP => 'دارای حساسیت امنیتی',
            self::GO_TO_PAYMENT_DIRECTLY => 'تنظیمات UX',
            self::APPOINTMENT_MODE => 'ساختار و ظاهر نوبت دهی',
            self::NEW_TPL_PRIMARY_DOCTOR => 'ساختار و ظاهر نوبت دهی',
            self::NEW_TPL_HERO_BADGE_TEXT => 'متن ها و دکمه های هدر صفحه اصلی',
            self::SITE_SECEND_SECTION_TITLE => 'بخش درباره',
            self::NEW_TPL_DOCTOR_EDUCATION => 'تحصیلات و آمار پزشک',
            self::NEW_TPL_DEVICES_DESCRIPTION => 'دستگاه‌ها و تجهیزات',
            self::NEW_TPL_HERO_IMAGE => 'تصاویر قالب جدید',
            self::HOME_ALERT_STATUS => 'نمایش پیغام در صفحه اصلی ',
            self::HEADER1_SHOW_BUTTON1 => 'کلید های روی هدر ',
            self::FAVICON_16 => 'آیکون مرورگر (Favicon)',
            self::SMS_CUSTOM_LINK_TO_USER_TEMPLATE => 'Voip',
            self::CONSULT_SMS_PATIENT_FIRST_ACTIVE => 'یادآوری اول مراجع · گیرنده: مراجع',
            self::CONSULT_SMS_PATIENT_SECOND_ACTIVE => 'یادآوری دوم مراجع · گیرنده: مراجع',
            self::CONSULT_SMS_PATIENT_FINAL_ACTIVE => 'یادآوری نهایی مراجع · گیرنده: مراجع',
            self::CONSULT_SMS_PRACTITIONER_REMINDER_ACTIVE => 'یادآوری هر نوبت · گیرنده: مشاور',
            self::CONSULT_SMS_PRACTITIONER_DAILY_ACTIVE => 'برنامه نوبت‌های فردا · گیرنده: مشاور',
            default => '',
        };
    }
    /**
     * Radio, select and checkbox options
     */
    public function options(): array
    {
        return match ($this) {
            self::ACTIVE_HEADER => [
                'search_header' => 'هدر با سرچ',
                'image_header' => 'هدر با معرفی',
                'ba_image' => 'هدر با عکس پس زمینه',
            ],
            self::APPOINTMENT_MODE => AppointmentModeEnum::options(),
            self::NEW_TPL_PRIMARY_DOCTOR => User::activeAppointmentDoctorOptions(),
            self::SMS_SENDER => [
                'shsms' => 'shsms',
                'ghasedak' => 'قاصدک',
                'parsasms' => 'پارس',
                'farazsms' => 'فراز',
                'ippannel' => 'آی پی پنل',
                'starpayam' => 'استار پیام',
            ],
            self::HEADER1_TITLE_COLOR => [
                'dark' => 'مشکی',
                'white' => 'سفید',
                'blue-500' => 'آبی',
                'brown' => 'قهوه ای',
            ],
            self::SUPPORT_USER_ROLE => User::adminSupportRoles(),
            self::PAYMEN_ACTIVE_DRIVER => [
                'zrinpal' => 'زرین پال',
                'parsian' => 'پارسیان',
                'saman' => 'سامان',
                'sep' => 'سپ',
                'zibal' => 'زیبال',
                'sadad' => 'سداد (بانک ملی)',
            ],
            default => []
        };
    }
}
