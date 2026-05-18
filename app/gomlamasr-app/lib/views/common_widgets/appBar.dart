import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/constants/assets.dart';
import 'package:gomlamasr/domain/registrationViewModel.dart';
import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:gomlamasr/views/store/favorite-stores.dart';
import 'package:share_plus/share_plus.dart';

class MyAppBar extends StatefulWidget implements PreferredSizeWidget {
  final double height;

  const MyAppBar({Key? key, this.height = 85}) : super(key: key);

  @override
  State<MyAppBar> createState() => _MyAppBarState();

  @override
  Size get preferredSize => Size.fromHeight(height);
}

class _MyAppBarState extends State<MyAppBar> {
  final CustomerLocalStorage _storage = Get.find<CustomerLocalStorage>();
  Worker? _profileWorker;

  @override
  void initState() {
    super.initState();

    // ✅ استمع لتغيير بيانات العميل من RegistrationViewModel
    if (Get.isRegistered<RegistrationViewModel>()) {
      final regVM = Get.find<RegistrationViewModel>();
      _profileWorker = ever(regVM.profileUpdated, (_) {
        if (mounted) setState(() {});
      });
    }
  }

  @override
  void dispose() {
    _profileWorker?.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final customer = _storage.getCustomer();

    return AppBar(
      backgroundColor: Get.theme.primaryColor,
      elevation: 4,
      toolbarHeight: widget.height,
      automaticallyImplyLeading: false,
      flexibleSpace: SafeArea(
        child: Padding(
          padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
          child: Row(
            crossAxisAlignment: CrossAxisAlignment.center,
            children: [
              // ── صورة + اسم تحتها ────────────────────────────
              GestureDetector(
                onTap: () => Get.toNamed('/profile'),
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    CircleAvatar(
                      radius: 20,
                      backgroundImage: (customer?.imageUrl != null &&
                              customer!.imageUrl!.isNotEmpty)
                          ? NetworkImage(customer.imageUrl!) as ImageProvider
                          : const AssetImage(Assets.imagesUser),
                    ),
                    const SizedBox(height: 2),
                    // Text(
                    //   customer?.name != null
                    //       ? (customer!.name!.length > 26
                    //           ? customer.name!.substring(0, 26)
                    //           : customer.name!)
                    //       : "Guest".tr,
                    //   style: const TextStyle(
                    //     fontSize: 13,
                    //     fontWeight: FontWeight.w900,
                    //     color: Colors.white,
                    //   ),
                    //   overflow: TextOverflow.ellipsis,
                    // ),
                  ],
                ),
              ),

              // ── اسم المتجر في المنتصف ───────────────────────
              Expanded(
                child: Center(
                  child: Text(
                    _storage.storeName ?? 'جملة مصر',
                    style: const TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.bold,
                      color: Colors.white,
                    ),
                    overflow: TextOverflow.ellipsis,
                    textAlign: TextAlign.center,
                  ),
                ),
              ),

              // ── الأزرار ──────────────────────────────────────
              Row(
                mainAxisSize: MainAxisSize.min,
                children: [
                  IconButton(
                    padding: EdgeInsets.zero,
                    constraints: const BoxConstraints(),
                    icon: const Icon(Icons.favorite_border,
                        color: Colors.white, size: 22),
                    onPressed: () => Get.to(() => const FavoriteStoresScreen()),
                  ),
                  const SizedBox(width: 8),
                  IconButton(
                    padding: EdgeInsets.zero,
                    constraints: const BoxConstraints(),
                    icon:
                        const Icon(Icons.share, color: Colors.white, size: 22),
                    onPressed: () {
                      final storeId = _storage.storeId ?? 0;
                      Share.share(
                        'حمّل تطبيق جملة مصر الآن 👇\n'
                        'https://play.google.com/store/apps/details?id=com.gomlamasrapp.app&referrer=store=$storeId',
                        subject: 'تطبيق جملة مصر',
                      );
                    },
                  ),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }
}
