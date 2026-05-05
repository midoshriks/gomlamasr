import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/constants/assets.dart';
import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:gomlamasr/views/store/favorite-stores.dart';
import 'package:share_plus/share_plus.dart';

class MyAppBar extends StatelessWidget implements PreferredSizeWidget {
  final double height;

  const MyAppBar({Key? key, this.height = kToolbarHeight}) : super(key: key);

  @override
  Widget build(BuildContext context) {
    final customerStorage = Get.find<CustomerLocalStorage>();
    final customer = customerStorage.getCustomer();

    return AppBar(
      backgroundColor: Get.theme.primaryColor,
      elevation: 4,

      /// 🔹 اسم المتجر
      title: Text(
        customerStorage.storeName ?? 'جملة مصر',
        style: const TextStyle(
          fontSize: 20,
          fontWeight: FontWeight.bold,
          color: Colors.white,
        ),
      ),

      leadingWidth: 160,

      leading: Row(
        children: [
          const SizedBox(width: 8),

          /// 🔹 صورة المستخدم
          GestureDetector(
            onTap: () {
              Get.toNamed('/profile');
            },
            child: CircleAvatar(
              radius: 20,
              backgroundImage:
                  (customer?.imageUrl != null && customer!.imageUrl!.isNotEmpty)
                      ? NetworkImage(customer.imageUrl!)
                      : const AssetImage(Assets.imagesUser) as ImageProvider,
            ),
          ),

          const SizedBox(width: 8),

          /// 🔹 اسم المستخدم
          Flexible(
            child: Text(
              customer?.name != null
                  ? (customer!.name!.length > 5
                      ? customer.name!.substring(0, 5)
                      : customer.name!)
                  : "Guest".tr,
              style: const TextStyle(
                fontSize: 16,
                fontWeight: FontWeight.w600,
                color: Colors.white,
              ),
            ),
          ),
        ],
      ),

      actions: [
        /// 🔹 زر المتاجر المتابعة
        IconButton(
          icon: const Icon(
            Icons.favorite_border,
            color: Colors.white,
          ),
          onPressed: () {
            Get.to(() => const FavoriteStoresScreen());
          },
        ),

        /// 🔹 زر مشاركة التطبيق
        IconButton(
          icon: const Icon(Icons.share, color: Colors.white),
          onPressed: () {
            final storeId = customerStorage.storeId ?? 0;

            Share.share(
              'حمّل تطبيق جملة مصر الآن 👇\n'
              'https://play.google.com/store/apps/details?id=com.gomlamasrapp.app&referrer=store=$storeId',
              subject: 'تطبيق جملة مصر',
            );
          },
        ),
      ],
    );
  }

  @override
  Size get preferredSize => Size.fromHeight(height);
}
// import 'package:flutter/material.dart';
// import 'package:get/get.dart';
// import 'package:gomlamasr/constants/assets.dart';
// // import 'package:gomlamasr/domain/FavoriteStoresViewModel.dart';
// // import 'package:gomlamasr/domain/storeViewModel.dart';
// // import 'package:gomlamasr/models/dto/store.dart';
// import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
// // import 'package:gomlamasr/models/source/local/store_local_storage.dart';
// // import 'package:gomlamasr/models/source/remote/api.dart';
// import 'package:gomlamasr/views/store/favorite-stores.dart';
// import 'package:share_plus/share_plus.dart';
// import 'package:shared_preferences/shared_preferences.dart';

// class MyAppBar extends StatelessWidget implements PreferredSizeWidget {
//   final double height;

//   const MyAppBar({Key? key, this.height = kToolbarHeight}) : super(key: key);

//   @override
//   Widget build(BuildContext context) {
//     return FutureBuilder<SharedPreferences>(
//       future: SharedPreferences.getInstance(),
//       builder: (context, snapshot) {
//         if (!snapshot.hasData) return const SizedBox();
//         final prefs = snapshot.data!;
//         final customerStorage = CustomerLocalStorage(sharedPreferences: prefs);
//         final customer = customerStorage.getCustomer();
//         // final bool isArabic = Get.locale?.languageCode == 'ar';

//         return AppBar(
//           backgroundColor: Get.theme.primaryColor,
//           elevation: 4,
//           // centerTitle: true,
//           title: Text(
//             customerStorage.storeName ?? 'جملة مصر',
//             style: const TextStyle(
//               fontSize: 20,
//               fontWeight: FontWeight.bold,
//               color: Colors.white,
//             ),
//           ),
//           leadingWidth: 160,
//           leading: Row(
//             children: [
//               const SizedBox(width: 8),
//               GestureDetector(
//                 onTap: () {
//                   Get.toNamed('/profile');
//                 },
//                 child: CircleAvatar(
//                   radius: 20,
//                   backgroundImage: (customer?.imageUrl != null &&
//                           customer!.imageUrl!.isNotEmpty)
//                       ? NetworkImage(customer.imageUrl!)
//                       : const AssetImage(Assets.imagesUser) as ImageProvider,
//                 ),
//               ),
//               const SizedBox(width: 8),
//               Flexible(
//                 // child: Text(
//                 //   customer?.name ?? "Guest".tr,
//                 //   // overflow: TextOverflow.ellipsis,
//                 //   style: const TextStyle(
//                 //     fontSize: 16,
//                 //     fontWeight: FontWeight.w600,
//                 //     color: Colors.white,
//                 //   ),
//                 // ),
//                 child: Text(
//                   customer?.name != null
//                       ? (customer!.name!.length > 5
//                           ? customer.name!.substring(0, 5)
//                           : customer.name!)
//                       : "Guest".tr,
//                   style: const TextStyle(
//                     fontSize: 16,
//                     fontWeight: FontWeight.w600,
//                     color: Colors.white,
//                   ),
//                 ),
//               ),
//             ],
//           ),
//           actions: [
//             IconButton(
//               icon: const Icon(
//                 Icons.favorite_border,
//                 color: Colors.white,
//               ),
//               onPressed: () {
//                 Get.to(() => FavoriteStoresScreen());
//                 // final vm = Get.find<FavoriteStoresViewModel>();
//                 // _showAddStoreDialog(vm);
//               },
//             ),
//             // 📤 زر مشاركة التطبيق
//             IconButton(
//               icon: const Icon(Icons.share, color: Colors.white),
//               onPressed: () async {
//                 final prefs = await SharedPreferences.getInstance();
//                 final storage = CustomerLocalStorage(sharedPreferences: prefs);

//                 // رقم المتجر اللي المستخدم سجل بيه (referrer)
//                 final storeId = storage.storeId ?? 0;

//                 print("📤 Share App Store ID: $storeId");

//                 Share.share(
//                   'حمّل تطبيق جملة مصر الآن 👇\n'
//                   'https://play.google.com/store/apps/details?id=com.gomlamasrapp.app&referrer=store=$storeId',
//                   subject: 'تطبيق جملة مصر',
//                 );
//               },
//             ),
//           ],
//         );
//       },
//     );
//   }

//   @override
//   Size get preferredSize => Size.fromHeight(height);
// }
