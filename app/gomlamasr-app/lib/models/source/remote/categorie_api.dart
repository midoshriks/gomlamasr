import 'package:dio/dio.dart';
import 'package:gomlamasr/models/dto/categorie.dart';

class CategorieApi {
  final Dio _dio;
  CategorieApi.withDio(this._dio);

  Future<List<Categorie>> loadCategorieList(
      {required String storePath, required int page}) async {
    try {
      final response = await _dio.get(
        '$storePath/categories',
        queryParameters: {
          'fields': 'id,name,image_front_small_url,subcategories',
          'page_size': 20,
        },
      );

      final List<Categorie> categories = (response.data['data'] as List)
          .map((e) => Categorie.fromMap(e))
          .where((c) =>
              c.name != null && // ✅ سيّبنا بس اسم وـ id
              c.id != null &&
              c.name!.isNotEmpty)
          // ❌ شيلنا: c.imagefrontsmallurl != null
          .toList();

      print("API رجّع ${categories.length} تصنيف صالح");
      return categories;
    } on DioException catch (e) {
      if (e.response != null) {
        print("خطأ من الـ API: ${e.response?.data}");
        if (e.response?.statusCode == 404) return [];
      } else {
        print("خطأ Dio: ${e.message}");
      }
      return [];
    }
  }

  Future<Categorie> loadCategorieById(
      {required String storePath, required BigInt id}) async {
    try {
      final response = await _dio.get(
        '$storePath/categories/$id',
        queryParameters: {'id': id},
      );

      final results = response.data['results'] as List;
      if (results.isNotEmpty) {
        return Categorie.fromRawJson(results.first);
      } else {
        return Categorie(
            id: 0, name: '', imagefrontsmallurl: null, subcategories: []);
      }
    } on DioException catch (e) {
      if (e.response != null) {
        print(e.response?.data);
      } else {
        print("خطأ Dio: ${e.message}");
      }
      return Categorie(
          id: 0, name: '', imagefrontsmallurl: null, subcategories: []);
    }
  }
}
// =============== ASSETS CODE ===============================

// import 'package:dio/dio.dart';
// import 'package:gomlamasr/models/dto/categorie.dart';

// class CategorieApi {
//   final Dio _dio;
//  CategorieApi.withDio(this._dio);

//   Future<List<Categorie>> loadCategorieList(
//       {required String storePath, required int page}) async {
//     try {
//       final response = await _dio.get(
//         '$storePath/categories',
//         queryParameters: {
//           'fields': 'id,name,image_front_small_url',
//           'page_size': 20,
//         },
//       );

//       final List<Categorie> categories =
//           (response.data['data'] as List) //! ['data'] no to use categories
//               .map((e) => Categorie.fromMap(e))
//               .where((c) =>
//                   c.imagefrontsmallurl != null &&
//                   c.name != null &&
//                   c.id != null &&
//                   c.name!.isNotEmpty)
//               .toList();

//       print("API رجّع ${categories.length} تصنيف صالح");
//       return categories;
//     } on DioException catch (e) {
//       if (e.response != null) {
//         print("خطأ من الـ API: ${e.response?.data}");
//         if (e.response?.statusCode == 404) return [];
//       } else {
//         print("خطأ Dio: ${e.message}");
//       }
//       return [];
//     }
//   }

//   Future<Categorie> loadCategorieById(
//       {required String storePath, required BigInt id}) async {
//     try {
//       final response = await _dio.get(
//         '$storePath/categories/$id', // عدّل لو الـ endpoint مختلف
//         queryParameters: {'id': id},
//       );

//       final results = response.data['results'] as List;
//       if (results.isNotEmpty) {
//         return Categorie.fromRawJson(results.first);
//       } else {
//         return Categorie(
//           id: 0,
//           name: '',
//           imagefrontsmallurl: null,
//           subcategories: [],
//         ); // تصنيف فارغ في حالة عدم وجود بيانات
//       }
//     } on DioException catch (e) {
//       if (e.response != null) {
//         print(e.response?.data);
//       } else {
//         print("خطأ Dio: ${e.message}");
//       }
//       return Categorie(
//         id: 0,
//         name: '',
//         imagefrontsmallurl: null,
//         subcategories: [],
//       ); // تصنيف فارغ في حالة الخطأ
//     }
//   }
// }
