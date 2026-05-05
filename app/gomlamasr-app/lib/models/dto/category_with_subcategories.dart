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

  factory SubCategory.fromRawJson(String str) =>
      SubCategory.fromMap(json.decode(str));

  String toRawJson() => json.encode(toMap());

  factory SubCategory.fromMap(Map<String, dynamic> json) {
    return SubCategory(
      id: json['id'],
      name: json['name'],
      imagefrontsmallurl: json['image_front_small_url'],
      description: json['description'],
    );
  }

  Map<String, dynamic> toMap() {
    final Map<String, dynamic> data = Map<String, dynamic>();
    data['id'] = id;
    data['name'] = name;
    data['image_front_small_url'] = imagefrontsmallurl;
    data['description'] = description;
    return data;
  }
}

class CategoryWithSubcategories {
  String? id;
  String? name;
  String? imagefrontsmallurl;
  String? description;
  List<SubCategory> subcategories;

  CategoryWithSubcategories({
    this.id,
    this.name,
    this.imagefrontsmallurl,
    this.description,
    this.subcategories = const [],
  });

  factory CategoryWithSubcategories.fromRawJson(String str) =>
      CategoryWithSubcategories.fromMap(json.decode(str));

  String toRawJson() => json.encode(toMap());

  factory CategoryWithSubcategories.fromMap(Map<String, dynamic> json) {
    return CategoryWithSubcategories(
      id: json['id'],
      name: json['name'],
      imagefrontsmallurl: json['image_front_small_url'],
      description: json['description'],
      subcategories: json['subcategories'] != null
          ? (json['subcategories'] as List)
              .map((e) => SubCategory.fromMap(e))
              .toList()
          : [],
    );
  }

  Map<String, dynamic> toMap() {
    final Map<String, dynamic> data = Map<String, dynamic>();
    data['id'] = id;
    data['name'] = name;
    data['image_front_small_url'] = imagefrontsmallurl;
    data['description'] = description;
    data['subcategories'] = subcategories.map((e) => e.toMap()).toList();
    return data;
  }
}