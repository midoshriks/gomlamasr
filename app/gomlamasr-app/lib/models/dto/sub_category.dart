import 'dart:convert';

class SubCategory {
  String? id;
  String? name;
  String? imagefrontsmallurl;
  String? description;

  SubCategory({
    this.id,
    this.name,
    this.imagefrontsmallurl,
    this.description,
  });

  // ---------------------------------------------------------------------------
  // JSON
  // ---------------------------------------------------------------------------
  factory SubCategory.fromRawJson(String str) =>
      SubCategory.fromMap(json.decode(str));

  String toRawJson() => json.encode(toMap());

  // ---------------------------------------------------------------------------
  // Maps
  // ---------------------------------------------------------------------------
  factory SubCategory.fromMap(Map<String, dynamic> json) {
    return SubCategory(
      id: json['id']?.toString(),
      name: json['name'],
      imagefrontsmallurl: json['image_front_small_url'],
      description: json['description'],
    );
  }

  Map<String, dynamic> toMap() {
    final Map<String, dynamic> data = {};
    data['id'] = id;
    data['name'] = name;
    data['image_front_small_url'] = imagefrontsmallurl;
    data['description'] = description;
    return data;
  }
}
