import 'package:gomlamasr/models/dto/cart.dart';
import 'package:gomlamasr/models/source/local/cart_local_storage.dart';

class CartRepositoryImpl implements CartRepository {
  final CartLocalStorage _cartLocalStorage;

  CartRepositoryImpl({
    required CartLocalStorage cartLocalStorage,
  }) : _cartLocalStorage = cartLocalStorage;

  @override
  Future<CartItem?> getCartItemById({required BigInt productId}) async {
    try {
      final cachedCartItem =
          await _cartLocalStorage.loadCartItem(cartItemId: productId);
      return cachedCartItem;
    } catch (e) {
      // Handle error: Log or show error to user
      print("Error getting CartItem by ID: $e");
      return null;
    }
  }

  @override
  Future<CartItem> insertCartItem(CartItem cartItem) async {
    try {
      // Save cartItem to local storage and return it.
      await _cartLocalStorage.saveCartItem(cartItem: cartItem);
      return cartItem;
    } catch (e) {
      // Handle error: Log or show error to user
      print("Error inserting CartItem: $e");
      rethrow;
    }
  }

  @override
  Future<List<CartItem>> getCartItemList() async {
    try {
      final cachedCartItemList = await _cartLocalStorage.loadCartItemList();
      return cachedCartItemList ?? [];
    } catch (e) {
      // Handle error: Log or show error to user
      print("Error getting CartItem list: $e");
      return [];
    }
  }

  @override
  Future<bool> removeCartItem({required CartItem cartItem}) async {
    try {
      final success =
          await _cartLocalStorage.removeCartItem(cartItem: cartItem);
      return success;
    } catch (e) {
      // Handle error: Log or show error to user
      print("Error removing CartItem: $e");
      return false;
    }
  }

  @override
  Future<CartItem> updateCartItem(CartItem cartItem) async {
    try {
      // Logic to update cartItem, assuming you want to update it in the local storage
      final success =
          await _cartLocalStorage.updateCartItem(cartItem: cartItem);
      if (success) {
        return cartItem; // Return the updated CartItem
      } else {
        throw Exception("Failed to update CartItem");
      }
    } catch (e) {
      // Handle error: Log or show error to user
      print("Error updating CartItem: $e");
      rethrow;
    }
  }

  @override
  Future<bool> saveCartItemList(List<CartItem> cartItemList) async {
    try {
      // Save list of cart items to local storage
      final success = await _cartLocalStorage.saveCartItemList(cartItemList);
      return success;
    } catch (e) {
      // Handle error: Log or show error to user
      print("Error saving CartItem list: $e");
      return false;
    }
  }
}

abstract class CartRepository {
  Future<CartItem> insertCartItem(CartItem cartItem);
  Future<CartItem> updateCartItem(CartItem cartItem);
  Future<bool> removeCartItem({required CartItem cartItem});
  Future<CartItem?> getCartItemById({required BigInt productId});
  Future<List<CartItem>> getCartItemList();
  Future<bool> saveCartItemList(List<CartItem> cartItemList);
}

// import 'package:gomlamasr/models/dto/cart.dart';
// import 'package:gomlamasr/models/source/local/cart_local_storage.dart';

// class CartRepositoryImpl implements CartRepository {
//   final CartLocalStorage _cartLocalStorage;

//   CartRepositoryImpl({
//     required CartLocalStorage cartLocalStorage,
//   }) : _cartLocalStorage = cartLocalStorage;

//   @override
//   CartItem? getCartItemById({required BigInt productId}) {
//     final cachedCartItem =
//         _cartLocalStorage.loadCartItem(cartItemId: productId);
//     return cachedCartItem!;
//   }

//   @override
//   Future<CartItem> insertCartItem(CartItem cartItem) async {
//     _cartLocalStorage.saveCartItem(cartItem: cartItem);
//     return cartItem;
//   }

//   @override
//   List<CartItem> getCartItemList() {
//     final cachedCartItemList = _cartLocalStorage.loadCartItemList();
//     return cachedCartItemList ?? [];
//   }

//   @override
//   Future<bool> removeCartItem({required CartItem cartItem}) async {
//     return _cartLocalStorage.removeCartItem(cartItem: cartItem);
//   }

//   @override
//   Future<CartItem> updateCartItem(CartItem cartItem) {
//     throw UnimplementedError();
//   }

//   @override
//   Future<bool> saveCartItemList(List<CartItem> cartItemList) {
//     return _cartLocalStorage.saveCartItemList(cartItemList);
//   }
// }

// abstract class CartRepository {
//   Future<CartItem> insertCartItem(CartItem cartItem);
//   Future<CartItem> updateCartItem(CartItem cartItem);
//   Future<bool> removeCartItem({required CartItem cartItem});
//   CartItem? getCartItemById({required BigInt productId});
//   List<CartItem> getCartItemList();
//   Future<bool> saveCartItemList(List<CartItem> cartItemList);
// }
