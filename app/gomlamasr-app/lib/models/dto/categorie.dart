import 'dart:convert';

class Subcategory {
  final int id;
  final String name;

  Subcategory({
    required this.id,
    required this.name,
  });

  factory Subcategory.fromMap(Map<String, dynamic> json) => Subcategory(
        id: json['id'] is int ? json['id'] : int.tryParse('${json['id']}') ?? 0,
        name: json['name'] ?? '',
      );

  Map<String, dynamic> toMap() => {
        'id': id,
        'name': name,
      };

  factory Subcategory.fromRawJson(String str) =>
      Subcategory.fromMap(json.decode(str));
  String toRawJson() => json.encode(toMap());
}

class Categorie {
  final int id;
  final String name;
  final String? imagefrontsmallurl;
  final List<Subcategory> subcategories;

  Categorie({
    required this.id,
    required this.name,
    this.imagefrontsmallurl,
    this.subcategories = const [],
  });

  factory Categorie.fromMap(Map<String, dynamic> json) => Categorie(
        id: json['id'] is int ? json['id'] : int.tryParse('${json['id']}') ?? 0,
        name: json['name'] ?? '',
        imagefrontsmallurl: json['image_front_small_url'],
        subcategories: (json['subcategories'] as List<dynamic>?)
                ?.map((x) => Subcategory.fromMap(x))
                .toList() ??
            [],
      );

  Map<String, dynamic> toMap() => {
        'id': id,
        'name': name,
        'image_front_small_url': imagefrontsmallurl,
        'subcategories': subcategories.map((x) => x.toMap()).toList(),
      };

  @override
  String toString() {
    return 'Categorie(id: $id, name: $name, image: $imagefrontsmallurl)';
  }
  

  factory Categorie.fromRawJson(String str) =>
      Categorie.fromMap(json.decode(str));
  String toRawJson() => json.encode(toMap());
}

// import 'dart:convert';

// class Subcategories {
//   String? id;
//   String? name;

//   Subcategories({this.id, this.name});
//   factory Subcategories.fromRawJson(String str) =>
//       Subcategories.fromMap(json.decode(str));

//   String toRawJson() => json.encode(toMap());

//   factory Subcategories.fromMap(Map<String, dynamic> json) {
//     return Subcategories(
//       id: json['id'],
//       name: json['name'],
//     );
//   }

//   Map<String, dynamic> toMap() {
//     final Map<String, dynamic> data = Map<String, dynamic>();
//     data['id'] = id;
//     data['name'] = name;
//     return data;
//   }
// }

// class Categorie {
//   String? id;
//   String? name;
//   String? imagefrontsmallurl;
//   List<Subcategories>? subcategories;

//   Categorie({
//     this.id,
//     this.name,
//     this.imagefrontsmallurl,
//     this.subcategories,
//   });

//   // ---------------------------------------------------------------------------
//   // JSON
//   // ---------------------------------------------------------------------------
//   factory Categorie.fromRawJson(String str) =>
//       Categorie.fromMap(json.decode(str));

//   String toRawJson() => json.encode(toMap());

//   // ---------------------------------------------------------------------------
//   // Maps
//   // ---------------------------------------------------------------------------

//   factory Categorie.fromMap(Map<String, dynamic> json) {
//     return Categorie(
//       id: json['id'],
//       name: json['name'],
//       imagefrontsmallurl: json['image_front_small_url'],
//       subcategories: json['subcategories'] != null
//           ? List<Subcategories>.from(
//               json['subcategories'].map((x) => Subcategories(
//                     id: x['id'],
//                     name: x['name'],
//                   )),
//             )
//           : null,
//     );
//   }

//   Map<String, dynamic> toMap() {
//     final Map<String, dynamic> data = Map<String, dynamic>();
//     data['id'] = id;
//     data['name'] = name;
//     data['image_front_small_url'] = imagefrontsmallurl;
//     if (subcategories != null) {
//       data['subcategories'] = subcategories;
//     }
//     return data;
//   }
// }
