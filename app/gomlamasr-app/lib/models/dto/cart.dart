import 'dart:convert';
import 'package:gomlamasr/models/dto/product.dart';

class CartItem extends Product {
  int itemQuantity;
  Map<int?, int?>? selectedAttributes;

  CartItem({
    required this.itemQuantity,
    this.selectedAttributes,
    String? id,
    String? productname,
    String? categories,
    String? imagefronturl,
    String? imagefrontsmallurl,
    String? imagenutritionurl,
    String? manufacturingplaces,
    String? quantity,
    String? brand,
    String? storehouse,
    String? shopName,
    String? offerName,
    int? offerLimit,
    String? description,
    String? stores,
    List<String>? images,
    List<ProductAttribute>? attributes,
    String? price,
    String? regularPrice,
    dynamic discount,
  }) : super(
          id: id,
          productname: productname,
          categories: categories,
          imagefronturl: imagefronturl,
          imagefrontsmallurl: imagefrontsmallurl,
          imagenutritionurl: imagenutritionurl,
          manufacturingplaces: manufacturingplaces,
          quantity: quantity,
          brand: brand,
          storehouse: storehouse,
          shopName: shopName,
          offerName: offerName,
          offerLimit: offerLimit,
          description: description,
          stores: stores,
          images: images,
          attributes: attributes,
          price: price,
          regularPrice: regularPrice,
          discount: discount,
        );

  CartItem copy() => copyWith();

  CartItem copyWith({
    int? itemQuantity,
    Map<int?, int?>? selectedAttributes,
    String? id,
    String? productname,
    String? categories,
    String? imagefronturl,
    String? imagefrontsmallurl,
    String? imagenutritionurl,
    String? manufacturingplaces,
    String? quantity,
    String? brand,
    String? storehouse,
    String? shopName,
    String? offerName,
    int? offerLimit,
    String? description,
    String? stores,
    List<String>? images,
    List<ProductAttribute>? attributes,
    String? price,
    String? regularPrice,
    dynamic discount,
  }) {
    return CartItem(
      itemQuantity: itemQuantity ?? this.itemQuantity,
      selectedAttributes: selectedAttributes ?? this.selectedAttributes,
      id: id ?? this.id,
      productname: productname ?? this.productname,
      categories: categories ?? this.categories,
      imagefronturl: imagefronturl ?? this.imagefronturl,
      imagefrontsmallurl: imagefrontsmallurl ?? this.imagefrontsmallurl,
      imagenutritionurl: imagenutritionurl ?? this.imagenutritionurl,
      manufacturingplaces: manufacturingplaces ?? this.manufacturingplaces,
      quantity: quantity ?? this.quantity,
      brand: brand ?? this.brand,
      storehouse: storehouse ?? this.storehouse,
      shopName: shopName ?? this.shopName,
      offerName: offerName ?? this.offerName,
      offerLimit: offerLimit ?? this.offerLimit,
      description: description ?? this.description,
      stores: stores ?? this.stores,
      images: images ?? this.images,
      attributes: attributes ?? this.attributes,
      price: price ?? this.price,
      regularPrice: regularPrice ?? this.regularPrice,
      discount: discount ?? this.discount,
    );
  }

  // JSON
  factory CartItem.fromRawJson(String str) =>
      CartItem.fromMap(json.decode(str));

  String toRawJson() => json.encode(toMap());

  factory CartItem.fromMap(Map<String, dynamic> json) {
    return CartItem(
      itemQuantity: json['itemQuantity'] ?? 1,
      selectedAttributes: json['selectedAttributes'] != null
          ? Map<int?, int?>.from(
              (json['selectedAttributes'] as Map<String, dynamic>)
                  .map((k, v) => MapEntry(int.tryParse(k), v as int)))
          : {},
      id: json['id'],
      productname: json['product_name'],
      categories: json['categories'],
      imagefronturl: json['image_front_url'],
      imagefrontsmallurl: json['image_front_small_url'],
      imagenutritionurl: json['image_nutrition_url'],
      manufacturingplaces: json['manufacturing_places'],
      quantity: json['quantity'],
      brand: json['brand'],
      storehouse: json['storehouse'],
      shopName: json['shop_name'],
      offerName: json['offer_name'],
      offerLimit: json['offer_limit'],
      description: json['description'],
      stores: json['stores'],
      images: json['images'] != null ? List<String>.from(json['images']) : [],
      attributes: json['attributes'] != null
          ? List<ProductAttribute>.from(
              json['attributes'].map((x) => ProductAttribute.fromMap(x)))
          : [],
      price: json['price'],
      regularPrice: json['regularPrice'],
      discount: json['discount'],
    );
  }

  @override
  Map<String, dynamic> toMap() {
    final data = super.toMap();
    data['itemQuantity'] = itemQuantity;
    data['selectedAttributes'] = selectedAttributes?.map(
      (key, value) => MapEntry(key.toString(), value),
    );
    return data;
  }
}
