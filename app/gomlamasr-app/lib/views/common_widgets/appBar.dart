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
      centerTitle: true,

      // ✅ قلل الـ leadingWidth
      leadingWidth: 120,

      leading: Row(
        children: [
          const SizedBox(width: 10),
          GestureDetector(
            onTap: () => Get.toNamed('/profile'),
            child: CircleAvatar(
              radius: 20,
              backgroundImage:
                  (customer?.imageUrl != null && customer!.imageUrl!.isNotEmpty)
                      ? NetworkImage(customer.imageUrl!)
                      : const AssetImage(Assets.imagesUser) as ImageProvider,
            ),
          ),
          const SizedBox(width: 6),
          Flexible(
            child: Text(
              customer?.name != null
                  ? (customer!.name!.length > 4
                      ? customer.name!.substring(0, 4)
                      : customer.name!)
                  : "Guest".tr,
              style: const TextStyle(
                fontSize: 16,
                fontWeight: FontWeight.w600,
                color: Colors.white,
              ),
              overflow: TextOverflow.ellipsis,
            ),
          ),
        ],
      ),

      // ✅ اسم المتجر كامل في المنتصف
      title: Text(
        customerStorage.storeName ?? 'جملة مصر',
        style: const TextStyle(
          fontSize: 18,
          fontWeight: FontWeight.bold,
          color: Colors.white,
        ),
        overflow: TextOverflow.ellipsis,
        textAlign: TextAlign.center,
      ),

      actions: [
        IconButton(
          icon: const Icon(Icons.favorite_border, color: Colors.white),
          onPressed: () => Get.to(() => const FavoriteStoresScreen()),
        ),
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
