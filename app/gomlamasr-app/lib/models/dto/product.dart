import 'dart:convert';

class Product {
  String? id;
  String? productname;
  String? categories;
  String? imagefronturl;
  String? imagefrontsmallurl;
  String? imagenutritionurl;
  String? manufacturingplaces;
  String? quantity;
  String? brand;
  String? storehouse;
  String? shopName;
  int? merchantId; // ✅ جديد
  String? offerName;
  int? offerLimit;
  String? description;
  String? stores;
  List<String>? images;
  List<ProductAttribute>? attributes;
  String? price;
  String? regularPrice;
  dynamic discount;

  Product({
    this.id,
    this.productname,
    this.categories,
    this.imagefronturl,
    this.imagefrontsmallurl,
    this.imagenutritionurl,
    this.manufacturingplaces,
    this.quantity,
    this.brand,
    this.storehouse,
    this.shopName,
    this.merchantId, // ✅ جديد
    this.offerName,
    this.offerLimit,
    this.description,
    this.stores,
    this.images,
    this.attributes,
    this.price,
    this.regularPrice,
    this.discount,
  });

  factory Product.fromRawJson(String str) => Product.fromMap(json.decode(str));

  String toRawJson() => json.encode(toMap());

  factory Product.fromMap(Map<String, dynamic> json) {
    return Product(
      id: json['id']?.toString(),
      productname: json['product_name']?.toString() ?? json['name']?.toString(),
      categories: json['categories']?.toString(),
      imagefronturl:
          json['image_front_url']?.toString() ?? json['image']?.toString(),
      imagefrontsmallurl: json['image_front_small_url']?.toString(),
      imagenutritionurl: json['image_nutrition_url']?.toString(),
      manufacturingplaces: json['manufacturing_places']?.toString(),
      quantity: json['quantity']?.toString(),
      brand: json['brand']?.toString(),
      storehouse: json['storehouse']?.toString(),
      shopName: json['shop_name']?.toString(),
      merchantId: json['merchant_id'] is int // ✅ جديد
          ? json['merchant_id']
          : int.tryParse(json['merchant_id']?.toString() ?? ''),
      offerName: json['offer_name']?.toString(),
      offerLimit: json['offer_limit'] is int
          ? json['offer_limit']
          : int.tryParse(json['offer_limit']?.toString() ?? ''),
      description: json['description']?.toString(),
      stores: json['stores']?.toString(),
      images: json['images'] != null
          ? List<String>.from(json['images'].map((x) => x.toString()))
          : [],
      attributes: json['attributes'] != null
          ? List<ProductAttribute>.from(
              json['attributes'].map((x) => ProductAttribute.fromMap(x)))
          : [],
      price: json['price']?.toString(),
      regularPrice:
          json['regularPrice']?.toString() ?? json['regular_price']?.toString(),
      discount: json['discount']?.toString(),
    );
  }

  Map<String, dynamic> toMap() {
    return {
      'id': id,
      'product_name': productname,
      'categories': categories,
      'image_front_url': imagefronturl,
      'image_front_small_url': imagefrontsmallurl,
      'image_nutrition_url': imagenutritionurl,
      'manufacturing_places': manufacturingplaces,
      'quantity': quantity,
      'brand': brand,
      'storehouse': storehouse,
      'shop_name': shopName,
      'merchant_id': merchantId, // ✅ جديد
      'offer_name': offerName,
      'offer_limit': offerLimit,
      'description': description,
      'stores': stores,
      'images': images ?? [],
      'attributes': attributes?.map((x) => x.toMap()).toList() ?? [],
      'price': price,
      'regularPrice': regularPrice,
      'discount': discount,
    };
  }
}

class ProductAttribute {
  final int? id;
  final String? name;
  final List<AttributeOption>? options;

  ProductAttribute({
    this.id,
    this.name,
    this.options,
  });

  factory ProductAttribute.fromMap(Map<String, dynamic> json) {
    return ProductAttribute(
      id: json['id'],
      name: json['name']?.toString(),
      options: json['options'] != null
          ? List<AttributeOption>.from(
              json['options'].map((x) => AttributeOption.fromMap(x)))
          : [],
    );
  }

  Map<String, dynamic> toMap() {
    return {
      'id': id,
      'name': name,
      'options': options?.map((x) => x.toMap()).toList() ?? [],
    };
  }
}

class AttributeOption {
  final int? id;
  final String? name;
  final int? stock;

  AttributeOption({
    this.id,
    this.name,
    this.stock,
  });

  factory AttributeOption.fromMap(Map<String, dynamic> json) {
    return AttributeOption(
      id: json['id'],
      name: json['name']?.toString(),
      stock: json['stock'],
    );
  }

  Map<String, dynamic> toMap() {
    return {
      'id': id,
      'name': name,
      'stock': stock,
    };
  }
}

// ============================= ASSETS CODE LOGC =================================

// import 'dart:convert';

// class Product {
//   String? id;
//   String? productname;
//   String? categories;
//   String? imagefronturl;
//   String? imagefrontsmallurl;
//   String? imagenutritionurl;
//   String? manufacturingplaces;
//   String? quantity;
//   String? brand;
//   String? storehouse;
//   String? shopName;
//   String? offerName;
//   int? offerLimit;
//   String? description;
//   String? stores;
//   List<String>? images;
//   List<ProductAttribute>? attributes;
//   String? price;
//   String? regularPrice;
//   dynamic discount; // ممكن تكون int أو double أو String
//   // dynamic discount; // ممكن تكون int أو double أو String

//   Product({
//     this.id,
//     this.productname,
//     this.categories,
//     this.imagefronturl,
//     this.imagefrontsmallurl,
//     this.imagenutritionurl,
//     this.manufacturingplaces,
//     this.quantity,
//     this.brand,
//     this.storehouse,
//     this.shopName,
//     this.offerName,
//     this.offerLimit,
//     this.description,
//     this.stores,
//     this.images,
//     this.attributes,
//     this.price,
//     this.regularPrice,
//     this.discount,
//   });

//   // ---------------------------------------------------------------------------
//   // JSON helpers
//   // ---------------------------------------------------------------------------
//   factory Product.fromRawJson(String str) => Product.fromMap(json.decode(str));
//   String toRawJson() => json.encode(toMap());

//   // ---------------------------------------------------------------------------
//   // Map helpers
//   // ---------------------------------------------------------------------------
//   factory Product.fromMap(Map<String, dynamic> json) {
//     return Product(
//       id: json['id']?.toString(),
//       productname: json['product_name'],
//       categories: json['categories']?.toString(),
//       imagefronturl: json['image_front_url'],
//       imagefrontsmallurl: json['image_front_small_url'],
//       imagenutritionurl: json['image_nutrition_url'],
//       manufacturingplaces: json['manufacturing_places'],
//       quantity: json['quantity']?.toString(),
//       brand: json['brand'],
//       storehouse: json['storehouse'],
//       shopName: json['shop_name'],
//       offerName: json['offer_name'],
//       offerLimit: json['offer_limit'] is int
//           ? json['offer_limit']
//           : int.tryParse(json['offer_limit']?.toString() ?? ''),
//       description: json['description'],
//       stores: json['stores'],
//       images: json['images'] != null
//           ? List<String>.from(json['images'].map((x) => x.toString()))
//           : [],
//       attributes: json['attributes'] != null
//           ? List<ProductAttribute>.from(
//               json['attributes'].map((x) => ProductAttribute.fromMap(x)))
//           : [],
//       price: json['price']?.toString(),
//       regularPrice: json['regularPrice']?.toString(),
//       discount: json['discount']?.toString(),
//       // discount: json['discount'],
//     );
//   }

//   Map<String, dynamic> toMap() {
//     return {
//       'id': id,
//       'product_name': productname,
//       'categories': categories,
//       'image_front_url': imagefronturl,
//       'image_front_small_url': imagefrontsmallurl,
//       'image_nutrition_url': imagenutritionurl,
//       'manufacturing_places': manufacturingplaces,
//       'quantity': quantity,
//       'brand': brand,
//       'storehouse': storehouse,
//       'shop_name': shopName,
//       'offer_name': offerName,
//       'offer_limit': offerLimit,
//       'description': description,
//       'stores': stores,
//       'images': images ?? [],
//       'attributes': attributes?.map((x) => x.toMap()).toList() ?? [],
//       'price': price,
//       'regularPrice': regularPrice,
//       'discount': discount,
//     };
//   }
// }

// // ---------------------------------------------------------------------------
// // ProductAttribute Model
// // ---------------------------------------------------------------------------
// class ProductAttribute {
//   final int? id;
//   final String? name;
//   final List<AttributeOption>? options;

//   ProductAttribute({
//     this.id,
//     this.name,
//     this.options,
//   });

//   factory ProductAttribute.fromMap(Map<String, dynamic> json) {
//     return ProductAttribute(
//       id: json['id'],
//       name: json['name'],
//       options: json['options'] != null
//           ? List<AttributeOption>.from(
//               json['options'].map((x) => AttributeOption.fromMap(x)))
//           : [],
//     );
//   }

//   Map<String, dynamic> toMap() {
//     return {
//       'id': id,
//       'name': name,
//       'options': options?.map((x) => x.toMap()).toList() ?? [],
//     };
//   }
// }

// // ---------------------------------------------------------------------------
// // AttributeOption Model
// // ---------------------------------------------------------------------------
// class AttributeOption {
//   final int? id;
//   final String? name;
//   final int? stock;

//   AttributeOption({
//     this.id,
//     this.name,
//     this.stock,
//   });

//   factory AttributeOption.fromMap(Map<String, dynamic> json) {
//     return AttributeOption(
//       id: json['id'],
//       name: json['name'],
//       stock: json['stock'],
//     );
//   }

//   Map<String, dynamic> toMap() {
//     return {
//       'id': id,
//       'name': name,
//       'stock': stock,
//     };
//   }
// }
