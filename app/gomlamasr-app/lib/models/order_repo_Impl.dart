import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:gomlamasr/models/source/remote/order_api.dart';
import 'package:gomlamasr/models/dto/order.dart';
import 'package:gomlamasr/models/dto/order_response.dart';

abstract class OrderRepository {
  Future<void> createOrder(OrderRequest order);

  // ✅ جديد
  Future<List<OrderResponse>> fetchOrdersByPhone(String phone);
}

class OrderRepoImpl implements OrderRepository {
  final OrderApi orderApi;
  final CustomerLocalStorage localStorage;

  OrderRepoImpl({required this.orderApi, required this.localStorage});

  String get storePath {
    final id = localStorage.storeId;
    if (id == null) throw Exception('storeId not set');
    return '/store/$id';
  }

  int get storeId {
    final id = localStorage.storeId;
    if (id == null) throw Exception('storeId not set');
    return id;
  }

  @override
  Future<void> createOrder(OrderRequest order) async {
    await orderApi.createOrder(storePath, order);
  }

  // ✅ جلب الطلبات + فلترة بالموبايل
  Future<List<OrderResponse>> fetchOrdersByPhone(String phone) {
    return orderApi.fetchOrdersByPhone(storePath, phone);
  }

  Future<List<int>> downloadOrderPdf(String orderId) async {
    final res = await orderApi.downloadOrderPdf(storePath, orderId);
    return List<int>.from(res.data);
  }
}


// import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
// import 'package:gomlamasr/models/source/remote/order_api.dart';
// import 'package:gomlamasr/models/dto/order.dart';

// abstract class OrderRepository {
//   Future<void> createOrder(OrderRequest order);
// }

// class OrderRepoImpl implements OrderRepository {
//   final OrderApi orderApi;
//   final CustomerLocalStorage localStorage;

//   OrderRepoImpl({required this.orderApi, required this.localStorage});

//   String get storePath {
//     final id = localStorage.storeId;
//     if (id == null) throw Exception('storeId not set');
//     return '/store/$id';
//   }

//   @override
//   Future<void> createOrder(OrderRequest order) async {
//     await orderApi.createOrder(storePath, order);
//   }
// }



