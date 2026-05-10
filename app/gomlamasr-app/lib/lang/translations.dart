import 'package:get/get.dart';

class MyTranslations extends Translations {
  @override
  Map<String, Map<String, String>> get keys => {
        'en': {
          // dashboardScreen
          'free_delivery': 'Free delivery',
          'categories': 'Categories',
          'quantity': 'Quantity',
          'last_viewed': 'Last viewed',
          'app_name': 'Gomla Masr',
          'tagline': 'Fastest delivery in the city',
          'shop_now': 'Shop now',
          'change_language': 'العربية',
          'seafood': 'Seafood',
          'vegetables': 'Vegetables',
          'fruits': 'Fruits',
          'snacks': 'Snacks',
          'canned_food': 'Canned food',
          'pasta_rice': 'Pasta, Rice',
          'home_supplies': 'Home Supplies',
          'woman_care': 'Woman care',
          'settings': 'Settings',
          'home': 'Home',
          'see_all': 'See All',
          'products': 'Products',
          'What_are_u_looking_for': 'What are u looking for',
          //WelcomeScreen
          'enter_mobile_number': 'Enter your mobile number',
          'verification_notice':
              'We will send you a verification code to your phone number.',
          //RegistrationScreen
          'agree_continue':
              'By clicking on “Continue” you are agreeing to our ',
          'continue': 'Continue',
          'your_favorite_store_code': 'Your favorite store code',
          'terms_of_use': 'terms of use',
          // ProfileScreen
          'profile_preferences': 'Profile preferences',
          'personal_data': 'Personal Data',
          'delivery_preferences': 'Delivery preferences',
          'change_location': 'Change location',
          'terms_conditions': 'Terms & Conditions',
          'about_us': 'About us',
          'logout': 'Logout',
          'show_requests': 'Show Requests',
          // CartScreen
          'cart_title': 'Cart 🛒',
          'cart_saved_message':
              'Your shopping cart will remain saved for the next 72 hours and we will send you a notification to complete your purchase.',
          'min_order_message':
              'Add more items to meet the 1200 EGP min order value',
          'total_price': 'Total price (with tax)',
          'thanks_checkout': 'Thanks for checking out!',
          'free_version_note':
              'This free starter version is designed for friends and developers, so not all features are available. If you have any questions feel free to contact us at',
          'settings_about': 'Settings > About us.',
          'close': 'Close',
          'checkout': 'Checkout',
          'currency': 'EGP',
          'cart_empty': 'Cart Empty',
          'checkout_success_message':
              'Your order has been placed successfully! We will process your order soon.',
          'cart_empty_message':
              'Your cart is currently empty. Start adding items to your cart to see them here.',
          // vegetable_detail.dart
          'search_hint': 'What are you looking for ?',
          'total_price_with_tax': 'Total price (with tax)',
          'add_to_cart': 'Add to cart',
          'expiration': 'Expiration',
          'reviews': 'Reviews',
          'request_data': 'Request data',

          // validate texts
          'invalid_phone': 'Invalid phone number',
          'field_required': 'This field is required',
          'please_enter_phone': 'Please enter phone number',
          'please_enter_valid_phone': 'Please enter valid phone number',
          'please_enter_store_code': 'Please enter store code',
        },
        'ar': {
          // dashboardScreen
          'free_delivery': 'توصيل مجاني',
          'categories': 'الأقسام',
          'quantity': 'الكمية',
          'last_viewed': 'آخر مشاهدة',
          'app_name': 'جملة مصر',
          'tagline': 'أسرع توصيل في الميدنة',
          'shop_now': 'تسوق الآن',
          'change_language': 'English',
          'seafood': 'مأكولات بحرية',
          'vegetables': 'خضروات',
          'fruits': 'فواكه',
          'snacks': 'وجبات خفيفة',
          'canned_food': 'أطعمة معلبة',
          'pasta_rice': 'مكرونة وأرز',
          'home_supplies': 'مستلزمات منزلية',
          'woman_care': 'عناية المرأة',
          'see_all': 'أكتشف المزيد',
          'settings': 'الأعدادات',
          'home': 'الرئسية',
          'What_are_u_looking_for': 'نفسك في أية ',
          'products': 'المنتجات',

          //WelcomeScreen
          'enter_mobile_number': 'أدخل رقم هاتفك المحمول',
          'verification_notice': 'سوف نرسل لك رمز تحقق على رقم هاتفك.',
          //RegistrationScreen
          'agree_continue': 'بالنقر على "متابعة" فإنك توافق على ',
          'continue': 'متابعة',
          'your_favorite_store_code': 'كود متجرك المفضل',
          'terms_of_use': 'شروط الاستخدام',
          // ProfileScreen
          'profile_preferences': 'الملف الشخصي',
          'personal_data': 'البيانات الشخصية',
          'delivery_preferences': 'التوصيل',
          'change_location': 'تغيير الموقع',
          'terms_conditions': 'الشروط والأحكام',
          'about_us': 'من نحن',
          'logout': 'تسجيل الخروج',
          'show_requests': 'عرض الطلبات',
          // CartScreen
          'cart_title': 'العربة',
          'cart_saved_message':
              'سيظل سلة التسوق الخاصة بك محفوظة لمدة 72 ساعة القادمة، وسنرسل لك إشعارًا لإكمال عملية الشراء.',
          'min_order_message':
              'أضف المزيد من المنتجات للوصول إلى الحد الأدنى لقيمة الطلب البالغة 1200 ج.م',
          'total_price': 'السعر الإجمالي (شامل الضريبة)',
          'thanks_checkout': 'شكرًا لإتمام عملية الشراء!',
          'free_version_note':
              'هذا الإصدار المجاني التجريبي مخصص للأصدقاء والمطورين، لذا قد لا تكون جميع الميزات متاحة. إذا كان لديك أي استفسار، لا تتردد في التواصل معنا على',
          'settings_about': 'الإعدادات > من نحن.',
          'close': 'إغلاق',
          'checkout': 'إتمام الشراء',
          'currency': 'جنية',
          'cart_empty': 'السلة فارغة',
          'checkout_success_message':
              'تم تقديم طلبك بنجاح! سنقوم بمعالجة طلبك قريبًا.',
          'cart_empty_message':
              'سلة التسوق الخاصة بك فارغة حاليًا. ابدأ في إضافة المنتجات إلى سلتك لرؤيتها هنا.',
          'request_data': 'بيانات طلب',
          // vegetable_detail.dart
          'search_hint': 'ما الذي تبحث عنه؟',
          'total_price_with_tax': 'السعر الإجمالي (شامل الضريبة)',
          'add_to_cart': 'أضف إلى السلة',
          'expiration': 'تاريخ الانتهاء',
          'reviews': 'التقييمات',
          'main': 'رئيسي',
          'private': 'خاص',

          // validate texts
          'invalid_phone': 'رقم الهاتف غير صالح',
          'field_required': 'هذا الحقل مطلوب',
          'please_enter_phone': 'يرجى إدخال رقم الهاتف',
          'please_enter_valid_phone': 'يرجى إدخال رقم هاتف صالح',
          'please_enter_store_code': 'يرجى إدخال كود المتجر',

          "order_pending": "قيد المراجعة",
          "order_canceled": "ملغي",
          "order_delivered": "تم التسليم",
          "order_hold": "قيد الانتظار",
          "order_confirmed": "تم التأكيد",
          "order_sending": "جاري الشحن",
          "order_price_receiving": "جاري استلام المبلغ",
          "order_warehouse_income": "دخل المخزن",
          "order_replacing": "استبدال",
          "order_delivered_merchant": "تم التسليم للتاجر",
          "order_ready_delivery": "جاهز للتسليم",
          "order_duplicate": "طلب مكرر",
          "order_customer_refused": "العميل رفض الاستلام",
          "order_unknown": "غير معروف"
        },
      };
}
