import 'package:dio/dio.dart';
import 'package:gomlamasr/models/dto/order.dart';
import 'package:gomlamasr/models/dto/order_response.dart';

class OrderApi {
  final Dio _dio;

  OrderApi.withDio(this._dio);

  /// إنشاء طلب جديد (Order)
  Future<void> createOrder(String storePath, OrderRequest order) async {
    try {
      final response = await _dio.post(
        '$storePath/orders/create',
        data: order.toJson(),
      );

      if (response.statusCode == 200 || response.statusCode == 201) {
        print('✅ Order created successfully: ${response.data}');
      } else {
        throw Exception('Failed to create order: ${response.statusCode}');
      }
    } on DioException catch (e) {
      print('❌ DioException: ${e.response?.data}');
      throw Exception(
          e.response?.data?.toString() ?? e.message ?? 'حدث خطأ غير متوقع');
    } catch (e) {
      print('❌ Unknown error: $e');
      throw Exception('Unexpected error: $e');
    }
  }

  /// جلب كل الطلبات لمتجر معين
  Future<List<OrderResponse>> fetchOrdersByPhone(
      String storePath, String phone) async {
    final response = await _dio.get('$storePath/orders/$phone');

    final List data = response.data['data'] ?? [];

    return data.map((e) => OrderResponse.fromJson(e)).toList();
  }

  Future<Response<dynamic>> downloadOrderPdf(String storePath, String orderId) {
    return _dio.get(
      '$storePath/orders/$orderId/pdf',
      options: Options(responseType: ResponseType.bytes),
    );
  }
}
