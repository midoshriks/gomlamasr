import 'package:get/get.dart';
import 'package:gomlamasr/models/dto/order_response.dart';
import 'package:gomlamasr/models/source/remote/api.dart';

class OrderResponseViewModel extends GetxController {
  final Api api;
  final String phone;

  OrderResponseViewModel({
    required this.api,
    required this.phone,
  });

  final orders = <OrderResponse>[].obs;
  final isLoading = false.obs;
  final errorMessage = ''.obs;

  @override
  void onInit() {
    super.onInit();
    loadOrders();
  }

  Future<void> loadOrders() async {
    try {
      isLoading.value = true;
      errorMessage.value = '';

      orders.value = await api.fetchOrdersByPhone(phone: phone);

      print('📡 Orders loaded: ${orders.length}');
    } catch (e) {
      errorMessage.value = e.toString();
      Get.snackbar('خطأ', errorMessage.value);
    } finally {
      isLoading.value = false;
    }
  }

  Future<void> refreshOrders() => loadOrders();
}
