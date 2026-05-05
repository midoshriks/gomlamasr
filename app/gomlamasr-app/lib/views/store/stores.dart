import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/domain/storeViewModel.dart';
import 'package:gomlamasr/models/dto/store.dart';
import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:gomlamasr/models/source/remote/api.dart';
import 'package:gomlamasr/views/common_widgets/custom_appbar.dart';

class StoreScreen extends StatelessWidget {
  // final StoreViewModel vm = Get.put(
  //   StoreViewModel(
  //     api: Get.find<ApiImpl>(),
  //     localStorage: Get.find<CustomerLocalStorage>(),
  //   ),
  // );

  // ✅ بعد
  final StoreViewModel vm = Get.find<StoreViewModel>();

  @override
  Widget build(BuildContext context) {
    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle(
        statusBarColor: Get.theme.primaryColor, // لون الـ StatusBar
        statusBarIconBrightness: Brightness.light, // أيقونات بيضاء
      ),
      child: SafeArea(
        child: Scaffold(
          backgroundColor: Get.theme.colorScheme.onBackground, // خلفية ناعمة
          appBar: CustomAppBar(
            title: "معلومات عن المتجر",
            backgroundColor: Get.theme.colorScheme.background, // نفس لون الثيم
            textColor: Colors.black87,
            centerTitle: true,
            bottomHeight: 0,
            borderRadius: 0,
            showBackButton: false,
            elevation: 4.0,
            shadowColor: const Color(0xFFDBDBDB),
          ),
          body: Obx(() {
            if (vm.loading.value) {
              return Center(child: CircularProgressIndicator());
            }

            if (vm.stores.isEmpty) {
              return Center(child: Text("No stores found"));
            }

            return ListView.separated(
              padding: const EdgeInsets.all(16),
              itemCount: vm.stores.length,
              separatorBuilder: (_, __) => const SizedBox(height: 12),
              itemBuilder: (_, i) {
                final Store store = vm.stores[i];
                final isSelected = store.id == vm.localStorage.storeId;

                return InkWell(
                  borderRadius: BorderRadius.circular(16),
                  onTap: () {
                    vm.switchStore(store);
                    Get.snackbar(
                        "تم تغيير المتجر", "أنت الآن في ${store.name}");
                  },
                  child: Container(
                    padding: const EdgeInsets.all(16),
                    decoration: BoxDecoration(
                      color: isSelected ? Colors.green.shade50 : Colors.white,
                      borderRadius: BorderRadius.circular(16),
                      border: Border.all(
                        color: isSelected ? Colors.green : Colors.grey.shade300,
                        width: 1.2,
                      ),
                      boxShadow: [
                        BoxShadow(
                          color: Colors.black.withOpacity(0.05),
                          blurRadius: 8,
                          offset: const Offset(0, 4),
                        )
                      ],
                    ),
                    child: Row(
                      children: [
                        Container(
                          padding: const EdgeInsets.all(12),
                          decoration: BoxDecoration(
                            color: isSelected
                                ? Colors.green
                                : Colors.grey.shade200,
                            shape: BoxShape.circle,
                          ),
                          child: Icon(
                            Icons.storefront,
                            color: isSelected ? Colors.white : Colors.black54,
                          ),
                        ),
                        const SizedBox(width: 16),
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                store.brand ?? store.name,
                                style: const TextStyle(
                                  fontSize: 16,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                              const SizedBox(height: 4),
                              Text(
                                store.address ?? '',
                                style: TextStyle(
                                  fontSize: 13,
                                  color: Colors.grey.shade600,
                                ),
                              ),
                            ],
                          ),
                        ),
                        if (isSelected)
                          const Icon(Icons.check_circle, color: Colors.green),
                      ],
                    ),
                  ),
                );
              },
            );
          }),
        ),
      ),
    );
  }
}
