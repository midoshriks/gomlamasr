import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/domain/registrationViewModel.dart';
import 'package:gomlamasr/models/source/remote/api.dart';
import 'package:gomlamasr/utils/app_snackbar.dart';
import 'package:gomlamasr/views/common_widgets/custom_appbar.dart';
import 'package:gomlamasr/domain/FavoriteStoresViewModel.dart';

class FavoriteStoresScreen extends StatelessWidget {
  const FavoriteStoresScreen({Key? key}) : super(key: key);

  // 🌐 Base URLs
  static const String baseImageUrl = Environment.environment == 'pro'
      ? 'https://gomlamasr.com/uploads/users/store_logo'
      : 'https://staging.gomlamasr.com/uploads/users/store_logo';

  @override
  Widget build(BuildContext context) {
    final FavoriteStoresViewModel vm = Get.find<FavoriteStoresViewModel>();

    // ✅ عند فتح الشاشة، حاول تزامن مع السيرفر
    WidgetsBinding.instance.addPostFrameCallback((_) {
      vm.loadFromServer();
    });

    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle(
        statusBarColor: Get.theme.primaryColor,
        statusBarIconBrightness: Brightness.light,
      ),
      child: SafeArea(
        child: Scaffold(
          appBar: CustomAppBar(
            title: "المتاجر المتابعة",
            backgroundColor: Get.theme.colorScheme.background,
            textColor: Colors.black87,
            centerTitle: true,
            bottomHeight: 0,
            borderRadius: 0,
            showBackButton: false,
            elevation: 4.0,
            shadowColor: const Color(0xFFDBDBDB),
            actions: [
              IconButton(
                icon: const Icon(Icons.add),
                onPressed: () => _showAddStoreDialog(vm),
              ),
              // ✅ زرار sync manual
              Obx(() => vm.isSyncing.value
                  ? const Padding(
                      padding: EdgeInsets.all(16.0),
                      child: SizedBox(
                        width: 18,
                        height: 18,
                        child: CircularProgressIndicator(strokeWidth: 2),
                      ),
                    )
                  : IconButton(
                      icon: const Icon(Icons.refresh),
                      onPressed: () => vm.loadFromServer(),
                    )),
            ],
          ),
          body: Obx(() {
            if (vm.isLoading.value) {
              return const Center(child: CircularProgressIndicator());
            }

            final stores = vm.favoriteStores;

            if (stores.isEmpty) {
              return RefreshIndicator(
                onRefresh: () => vm.loadFromServer(),
                child: ListView(
                  children: const [
                    SizedBox(height: 200),
                    Center(
                      child: Text(
                        'لا توجد متاجر متابعة',
                        style: TextStyle(fontSize: 16),
                      ),
                    ),
                  ],
                ),
              );
            }

            return RefreshIndicator(
              onRefresh: () => vm.loadFromServer(),
              child: ListView.builder(
                padding: const EdgeInsets.all(12),
                itemCount: stores.length,
                itemBuilder: (context, index) {
                  final store = stores[index];
                  final storeName = vm.getStoreName(store);
                  final storeLogo = store['store_logo'];

                  return Dismissible(
                    // key: ValueKey(store['code']),
                    key: ValueKey(store['code'] ?? store['id']),
                    direction: DismissDirection.endToStart,
                    background: Container(
                      alignment: Alignment.centerRight,
                      padding: const EdgeInsets.symmetric(horizontal: 20),
                      color: Colors.red,
                      child: const Icon(Icons.delete, color: Colors.white),
                    ),
                    confirmDismiss: (_) => _confirmDelete(storeName),
                    // onDismissed: (_) async {
                    //   // await vm.removeStore(store['code']);
                    //   await vm.removeStore(store['code'] ?? store['id']);
                    //   Get.snackbar('تم', 'تم حذف المتجر');
                    // },
                    // ✅ بعد
                    onDismissed: (_) async {
                      final dynamic rawCode = store['code'] ?? store['id'];
                      final int? code = rawCode is int
                          ? rawCode
                          : int.tryParse(rawCode.toString());
                      if (code == null) {
                        // Get.snackbar('خطأ', 'كود المتجر غير صحيح');
                        AppSnackbar.error('كود المتجر غير صحيح');
                        return;
                      }
                      await vm.removeStore(code);
                      // Get.snackbar('تم', 'تم حذف المتجر');
                      // ✅ نجاح
                      AppSnackbar.success('تم حذف المتجر');
                    },
                    child: Card(
                      elevation: 2,
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12),
                      ),
                      child: ListTile(
                        leading: storeLogo != null &&
                                storeLogo.toString().isNotEmpty
                            ? ClipRRect(
                                borderRadius: BorderRadius.circular(12),
                                child: Image.network(
                                  '$baseImageUrl/$storeLogo',
                                  width: 50,
                                  height: 50,
                                  fit: BoxFit.cover,
                                  errorBuilder: (context, error, stackTrace) =>
                                      Container(
                                    width: 50,
                                    height: 50,
                                    decoration: BoxDecoration(
                                      color: Colors.grey[200],
                                      borderRadius: BorderRadius.circular(12),
                                    ),
                                    child: const Icon(Icons.store,
                                        color: Colors.grey),
                                  ),
                                ),
                              )
                            : Container(
                                width: 50,
                                height: 50,
                                decoration: BoxDecoration(
                                  color: Colors.grey[200],
                                  borderRadius: BorderRadius.circular(12),
                                ),
                                child:
                                    const Icon(Icons.store, color: Colors.grey),
                              ),
                        title: Text(
                          storeName,
                          style: const TextStyle(fontWeight: FontWeight.bold),
                        ),
                        subtitle:
                            Text('كود المتجر: ${store['code'] ?? store['id']}'),
                        // subtitle: Text('كود المتجر: ${store['code']}'),
                        trailing: ElevatedButton(
                          onPressed: () async {
                            // ✅ دلوقتي switchStore بيستدعي /change-shop تلقائي
                            await vm.switchStore(store);
                          },
                          style: ElevatedButton.styleFrom(
                            backgroundColor: Get.theme.primaryColor,
                            shape: RoundedRectangleBorder(
                              borderRadius: BorderRadius.circular(25),
                            ),
                          ),
                          child: const Text(
                            'تبديل',
                            style: TextStyle(color: Colors.white),
                          ),
                        ),
                      ),
                    ),
                  );
                },
              ),
            );
          }),
        ),
      ),
    );
  }

  Future<bool> _confirmDelete(String storeName) async {
    return await Get.dialog<bool>(
          AlertDialog(
            title: const Text('تأكيد الحذف'),
            content: Text('هل تريد حذف "$storeName" من المتاجر المتابعة؟'),
            actions: [
              TextButton(
                onPressed: () => Get.back(result: false),
                child: const Text('إلغاء'),
              ),
              ElevatedButton(
                onPressed: () => Get.back(result: true),
                style: ElevatedButton.styleFrom(
                  backgroundColor: Get.theme.primaryColor,
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(25),
                  ),
                ),
                child: const Text(
                  'حذف',
                  style: TextStyle(color: Colors.white),
                ),
              ),
            ],
          ),
        ) ??
        false;
  }

  void _showAddStoreDialog(FavoriteStoresViewModel vm) {
    final controller = TextEditingController();

    Get.dialog(
      AlertDialog(
        title: const Text('إضافة متجر'),
        content: TextField(
          controller: controller,
          keyboardType: TextInputType.number,
          decoration: const InputDecoration(
            hintText: 'كود المتجر',
            border: OutlineInputBorder(),
          ),
        ),
        actions: [
          TextButton(
            onPressed: Get.back,
            child: const Text('إلغاء'),
          ),
          ElevatedButton(
            onPressed: () async {
              final code = int.tryParse(controller.text.trim());
              if (code == null) {
                // Get.snackbar('خطأ', 'كود غير صحيح');
                AppSnackbar.error('كود غير صحيح');

                return;
              }

              Get.back(); // إغلاق الـ Dialog

              // ✅ 1) نتحقق أن المتجر موجود على السيرفر
              vm.isLoading.value = true;
              try {
                final ApiImpl api = Get.find<ApiImpl>();
                final List stores = await api.fetchStores();
                final store = stores.firstWhereOrNull((s) => s.id == code);

                if (store == null) {
                  vm.isLoading.value = false;
                  // Get.snackbar('خطأ', 'المتجر غير موجود');
                  AppSnackbar.error('المتجر غير موجود');

                  return;
                }

                final storeName = store.storeNameEn ?? 'متجر بدون اسم';

                // ✅ 2) تأكيد من المستخدم
                final confirmed = await Get.dialog<bool>(
                      AlertDialog(
                        title: const Text('تأكيد المتجر'),
                        content: Text(storeName),
                        actions: [
                          TextButton(
                            onPressed: () => Get.back(result: false),
                            child: const Text('إلغاء'),
                          ),
                          ElevatedButton(
                            onPressed: () => Get.back(result: true),
                            style: ElevatedButton.styleFrom(
                              backgroundColor: Get.theme.primaryColor,
                              shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(25),
                              ),
                            ),
                            child: const Text(
                              'تأكيد',
                              style: TextStyle(color: Colors.white),
                            ),
                          ),
                        ],
                      ),
                    ) ??
                    false;

                if (!confirmed) {
                  vm.isLoading.value = false;
                  return;
                }

                // ✅ 3) الأهم - switchStore بيستدعي /change-shop
                // اللي بيضيف المتجر تلقائي في follow_customers على السيرفر
                await vm.switchStore({
                  'code': store.id,
                  'store_name_en': storeName,
                  'store_logo': store.storeLogo,
                });

                // ✅ 4) تزامن نهائي من السيرفر عشان الـ local يبقى محدث
                await vm.loadFromServer();
              } catch (e) {
                print('❌ Error adding store: $e');
                // Get.snackbar('خطأ', 'حدث خطأ أثناء إضافة المتجر');
                AppSnackbar.error('حدث خطأ أثناء إضافة المتجر');
              } finally {
                vm.isLoading.value = false;
              }
            },
            style: ElevatedButton.styleFrom(
              backgroundColor: Get.theme.primaryColor,
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(25),
              ),
            ),
            child: const Text(
              'متابعة',
              style: TextStyle(color: Colors.white),
            ),
          ),
        ],
      ),
    );
  }
}
