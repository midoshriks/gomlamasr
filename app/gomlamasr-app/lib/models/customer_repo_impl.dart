// lib/models/customer_repo_impl.dart
import 'package:dio/dio.dart';
import 'package:gomlamasr/models/dto/customer_dto.dart';

class CustomerRepoImpl {
  final dynamic api;

  CustomerRepoImpl({required this.api});

  // ✅ القديم - create customer بدون password (سيبه زي ما هو)
  Future<Map<String, dynamic>> createCustomer({required String phone}) async {
    final payload = {'phone': phone};
    try {
      if (api != null && api.dio != null) {
        final Response resp = await api.dio.post(
          'https://uat-api.gomlamasr.com/api/customers/create',
          data: payload,
          queryParameters: {'db': 'pro'},
        );
        if (resp.data is Map<String, dynamic>) {
          return Map<String, dynamic>.from(resp.data);
        } else {
          throw Exception('Unexpected response format');
        }
      }
      throw Exception('ApiImpl does not expose dio or post() method');
    } on DioException catch (e) {
      return _handleDioError(e);
    } catch (e) {
      return {'error': e.toString()};
    }
  }

  // ✅ register
  Future<Map<String, dynamic>> registerCustomer({
    required String phone,
    required String password,
    required String passwordConfirmation,
    required String email,
    required int shopeId,
    String? name,
    String? phone2,
    String? imagePath,
    int? stateId,
    int? cityId,
    String? street,
    String? home,
    String? flat,
    String? note,
    int? shopeNawId,
  }) async {
    try {
      final formData = FormData.fromMap({
        'phone': phone,
        'password': password,
        'password_confirmation': passwordConfirmation,
        'email': email,
        'shope_id': shopeId,
        if (shopeNawId != null) 'shope_naw_id': shopeNawId,
        if (name != null && name.isNotEmpty) 'name': name,
        if (phone2 != null && phone2.isNotEmpty) 'phone_2': phone2,
        if (stateId != null) 'state_id': stateId,
        if (cityId != null) 'city_id': cityId,
        if (street != null && street.isNotEmpty) 'street': street,
        if (home != null && home.isNotEmpty) 'home': home,
        if (flat != null && flat.isNotEmpty) 'flat': flat,
        if (note != null && note.isNotEmpty) 'note': note,
        if (imagePath != null)
          'image': await MultipartFile.fromFile(
            imagePath,
            filename: imagePath.split('/').last,
          ),
      });

      final Response resp = await api.dio.post(
        'https://uat-api.gomlamasr.com/api/customer/register',
        data: formData,
        queryParameters: {'db': 'pro'},
        options: Options(headers: {'Accept': 'application/json'}),
      );

      if (resp.data is Map<String, dynamic>) {
        return Map<String, dynamic>.from(resp.data);
      }
      throw Exception('Unexpected response format');
    } on DioException catch (e) {
      return _handleDioError(e);
    } catch (e) {
      return {'error': e.toString()};
    }
  }

  // ✅ getProfile
  Future<Map<String, dynamic>> getProfile({required String token}) async {
    try {
      final Response resp = await api.dio.get(
        'https://uat-api.gomlamasr.com/api/customer/profile',
        queryParameters: {'db': 'pro'},
        options: Options(headers: {
          'Accept': 'application/json',
          'Authorization': 'Bearer $token',
        }),
      );
      if (resp.data is Map<String, dynamic>) {
        return Map<String, dynamic>.from(resp.data);
      }
      throw Exception('Unexpected response format');
    } on DioException catch (e) {
      return _handleDioError(e);
    } catch (e) {
      return {'error': e.toString()};
    }
  }

  // ✅ updateProfile
  Future<Map<String, dynamic>> updateProfile({
    required String token,
    String? name,
    String? email,
    String? phone2,
    int? stateId,
    int? cityId,
    String? street,
    String? home,
    String? flat,
    String? note,
    String? imagePath,
  }) async {
    try {
      final formData = FormData.fromMap({
        if (name != null) 'name': name,
        if (email != null) 'email': email,
        if (phone2 != null) 'phone_2': phone2,
        if (stateId != null) 'state_id': stateId,
        if (cityId != null) 'city_id': cityId,
        if (street != null) 'street': street,
        if (home != null) 'home': home,
        if (flat != null) 'flat': flat,
        if (note != null) 'note': note,
        if (imagePath != null)
          'image': await MultipartFile.fromFile(
            imagePath,
            filename: imagePath.split('/').last,
          ),
      });

      final Response resp = await api.dio.post(
        'https://uat-api.gomlamasr.com/api/customer/update-profile',
        data: formData,
        queryParameters: {'db': 'pro'},
        options: Options(headers: {
          'Accept': 'application/json',
          'Authorization': 'Bearer $token',
        }),
      );

      if (resp.data is Map<String, dynamic>) {
        return Map<String, dynamic>.from(resp.data);
      }
      throw Exception('Unexpected response format');
    } on DioException catch (e) {
      return _handleDioError(e);
    } catch (e) {
      return {'error': e.toString()};
    }
  }

  // ✅ changeShop
  Future<Map<String, dynamic>> changeShop({
    required String token,
    required int shopeId,
    int? shopeNawId,
  }) async {
    try {
      final Response resp = await api.dio.post(
        'https://uat-api.gomlamasr.com/api/customer/change-shop',
        data: {
          'shope_id': shopeId,
          if (shopeNawId != null) 'shope_naw_id': shopeNawId,
        },
        queryParameters: {'db': 'pro'},
        options: Options(headers: {
          'Accept': 'application/json',
          'Authorization': 'Bearer $token',
        }),
      );
      if (resp.data is Map<String, dynamic>) {
        return Map<String, dynamic>.from(resp.data);
      }
      throw Exception('Unexpected response format');
    } on DioException catch (e) {
      return _handleDioError(e);
    } catch (e) {
      return {'error': e.toString()};
    }
  }

  // unfollowStore
  Future<Map<String, dynamic>> unfollowStore({
    required String token,
    required int storeId,
    required int customerId,
  }) async {
    try {
      final Response resp = await api.dio.post(
        'https://uat-api.gomlamasr.com/api/store/$storeId/follow',
        data: {
          'follow': false,
          'customerId': customerId,
        },
        queryParameters: {'db': 'uat'},
        // queryParameters: {'db': 'pro'},
        options: Options(headers: {
          'Accept': 'application/json',
          'Authorization': 'Bearer $token',
        }),
      );
      print('✅ Unfollowed store $storeId');
      if (resp.data is Map<String, dynamic>) {
        return Map<String, dynamic>.from(resp.data);
      }
      return {'message': 'success'};
    } on DioException catch (e) {
      print('❌ Unfollow DioException: ${e.response?.data}');
      return _handleDioError(e);
    } catch (e) {
      return {'error': e.toString()};
    }
  }

  // ✅ logoutOnServer
  Future<Map<String, dynamic>> logoutOnServer({required String token}) async {
    try {
      final Response resp = await api.dio.post(
        'https://uat-api.gomlamasr.com/api/customer/logout',
        queryParameters: {'db': 'pro'},
        options: Options(headers: {
          'Accept': 'application/json',
          'Authorization': 'Bearer $token',
        }),
      );
      if (resp.data is Map<String, dynamic>) {
        return Map<String, dynamic>.from(resp.data);
      }
      return {'message': 'تم تسجيل الخروج'};
    } on DioException catch (e) {
      return _handleDioError(e);
    } catch (e) {
      return {'error': e.toString()};
    }
  }

  // ✅ fetchCustomerById
  Future<CustomerDto?> fetchCustomerById({
    required int customerId,
    required int storeId,
  }) async {
    try {
      if (api != null && api.dio != null) {
        final Response resp = await api.dio.get(
          'https://uat-api.gomlamasr.com/api/store/$storeId/customers/$customerId',
          queryParameters: {'db': 'pro'},
        );
        final data = resp.data;
        final customerJson =
            (data is Map && data['data'] != null) ? data['data'] : data;
        if (customerJson is Map<String, dynamic>) {
          return CustomerDto.fromJson(customerJson);
        }
        if (customerJson is Map) {
          return CustomerDto.fromJson(Map<String, dynamic>.from(customerJson));
        }
        return null;
      }
      throw Exception('ApiImpl does not expose dio');
    } on DioException catch (_) {
      return null;
    } catch (_) {
      return null;
    }
  }

  // ========================================================================
  // ✅ NEW - Forgot Password (بالهاتف → واتساب أو إيميل)
  // ========================================================================
  Future<Map<String, dynamic>> forgotPasswordByPhone({
    required String phone,
  }) async {
    try {
      // تنظيف الرقم
      final cleanPhone = phone.trim().replaceAll(RegExp(r'[^\d]'), '');

      final Response resp = await api.dio.post(
        'https://uat-api.gomlamasr.com/api/customer/forgot-password',
        data: {'phone': cleanPhone},
        queryParameters: {'db': 'pro'},
        options: Options(headers: {'Accept': 'application/json'}),
      );

      print('✅ ForgotPassword(phone) response: ${resp.data}');

      if (resp.data is Map<String, dynamic>) {
        return Map<String, dynamic>.from(resp.data);
      }
      throw Exception('Unexpected response format');
    } on DioException catch (e) {
      print('❌ ForgotPassword DioException: ${e.response?.data}');
      return _handleDioError(e);
    } catch (e) {
      return {'error': e.toString()};
    }
  }

  // ========================================================================
  // ✅ NEW - Forgot Password by Email (بالإيميل → كود على الإيميل)
  // ========================================================================
  Future<Map<String, dynamic>> forgotPasswordByEmail({
    required String email,
  }) async {
    try {
      final Response resp = await api.dio.post(
        'https://uat-api.gomlamasr.com/api/customer/forgot-password-email',
        data: {'email': email.trim()},
        queryParameters: {'db': 'pro'},
        options: Options(headers: {'Accept': 'application/json'}),
      );

      print('✅ ForgotPassword(email) response: ${resp.data}');

      if (resp.data is Map<String, dynamic>) {
        return Map<String, dynamic>.from(resp.data);
      }
      throw Exception('Unexpected response format');
    } on DioException catch (e) {
      print('❌ ForgotPasswordEmail DioException: ${e.response?.data}');
      return _handleDioError(e);
    } catch (e) {
      return {'error': e.toString()};
    }
  }

  // ========================================================================
  // ✅ NEW - Reset Password (تغيير الباسورد بالكود)
  // ========================================================================
  Future<Map<String, dynamic>> resetPassword({
    required String phone,
    required String code,
    required String password,
    required String passwordConfirmation,
  }) async {
    try {
      final cleanPhone = phone.trim().replaceAll(RegExp(r'[^\d]'), '');

      final Response resp = await api.dio.post(
        'https://uat-api.gomlamasr.com/api/customer/reset-password',
        data: {
          'phone': cleanPhone,
          'code': code.trim(),
          'password': password,
          'password_confirmation': passwordConfirmation,
        },
        queryParameters: {'db': 'pro'},
        options: Options(headers: {'Accept': 'application/json'}),
      );

      print('✅ ResetPassword response: ${resp.data}');

      if (resp.data is Map<String, dynamic>) {
        return Map<String, dynamic>.from(resp.data);
      }
      throw Exception('Unexpected response format');
    } on DioException catch (e) {
      print('❌ ResetPassword DioException: ${e.response?.data}');
      return _handleDioError(e);
    } catch (e) {
      return {'error': e.toString()};
    }
  }

  // ✅ Helper
  Map<String, dynamic> _handleDioError(DioException e) {
    if (e.response?.data != null) {
      try {
        return Map<String, dynamic>.from(e.response!.data);
      } catch (_) {
        return {'error': e.response?.data.toString()};
      }
    }
    return {'error': e.message ?? 'Network error'};
  }
}
// ======================================================================

// // lib/models/customer_repo_impl.dart
// import 'package:dio/dio.dart';
// import 'package:gomlamasr/models/dto/customer_dto.dart';

// class CustomerRepoImpl {
//   final dynamic api;

//   CustomerRepoImpl({required this.api});

//   // ✅ القديم - create customer بدون password (سيبه زي ما هو للـ backward compatibility)
//   Future<Map<String, dynamic>> createCustomer({required String phone}) async {
//     final payload = {'phone': phone};
//     try {
//       if (api != null && api.dio != null) {
//         final Response resp = await api.dio.post(
//           'https://uat-api.gomlamasr.com/api/customers/create',
//           data: payload,
//           queryParameters: {'db': 'pro'},
//         );
//         if (resp.data is Map<String, dynamic>) {
//           return Map<String, dynamic>.from(resp.data);
//         } else {
//           throw Exception('Unexpected response format');
//         }
//       }
//       throw Exception('ApiImpl does not expose dio or post() method');
//     } on DioException catch (e) {
//       return _handleDioError(e);
//     } catch (e) {
//       return {'error': e.toString()};
//     }
//   }

//   // ✅ register - تسجيل حساب جديد مع كل الحقول الجديدة
//   Future<Map<String, dynamic>> registerCustomer({
//     required String phone,
//     required String password,
//     required String passwordConfirmation,
//     required String email,
//     required int shopeId,
//     String? name,
//     String? phone2,
//     String? imagePath,
//     int? stateId,
//     int? cityId,
//     String? street,
//     String? home,
//     String? flat,
//     String? note,
//     int? shopeNawId,
//   }) async {
//     try {
//       final formData = FormData.fromMap({
//         'phone': phone,
//         'password': password,
//         'password_confirmation': passwordConfirmation,
//         'email': email,
//         'shope_id': shopeId,
//         if (shopeNawId != null) 'shope_naw_id': shopeNawId,
//         if (name != null && name.isNotEmpty) 'name': name,
//         if (phone2 != null && phone2.isNotEmpty) 'phone_2': phone2,
//         if (stateId != null) 'state_id': stateId,
//         if (cityId != null) 'city_id': cityId,
//         if (street != null && street.isNotEmpty) 'street': street,
//         if (home != null && home.isNotEmpty) 'home': home,
//         if (flat != null && flat.isNotEmpty) 'flat': flat,
//         if (note != null && note.isNotEmpty) 'note': note,
//         if (imagePath != null)
//           'image': await MultipartFile.fromFile(
//             imagePath,
//             filename: imagePath.split('/').last,
//           ),
//       });

//       final Response resp = await api.dio.post(
//         'https://uat-api.gomlamasr.com/api/customer/register',
//         data: formData,
//         queryParameters: {'db': 'pro'},
//         options: Options(headers: {'Accept': 'application/json'}),
//       );

//       print('✅ Register Success: ${resp.data}');

//       if (resp.data is Map<String, dynamic>) {
//         return Map<String, dynamic>.from(resp.data);
//       }
//       throw Exception('Unexpected response format');
//     } on DioException catch (e) {
//       print('❌ Register DioException: ${e.response?.data}');
//       return _handleDioError(e);
//     } catch (e) {
//       return {'error': e.toString()};
//     }
//   }

//   // ✅ NEW - جلب بيانات البروفايل من السيرفر (مع current_shop و followed_shops)
//   Future<Map<String, dynamic>> getProfile({required String token}) async {
//     try {
//       final Response resp = await api.dio.get(
//         'https://uat-api.gomlamasr.com/api/customer/profile',
//         queryParameters: {'db': 'pro'},
//         options: Options(
//           headers: {
//             'Accept': 'application/json',
//             'Authorization': 'Bearer $token',
//           },
//         ),
//       );

//       print('✅ Profile Success: ${resp.data}');

//       if (resp.data is Map<String, dynamic>) {
//         return Map<String, dynamic>.from(resp.data);
//       }
//       throw Exception('Unexpected response format');
//     } on DioException catch (e) {
//       print('❌ Profile DioException: ${e.response?.data}');
//       return _handleDioError(e);
//     } catch (e) {
//       return {'error': e.toString()};
//     }
//   }

//   // ✅ NEW - تحديث بيانات العميل والعنوان
//   Future<Map<String, dynamic>> updateProfile({
//     required String token,
//     String? name,
//     String? email,
//     String? phone2,
//     int? stateId,
//     int? cityId,
//     String? street,
//     String? home,
//     String? flat,
//     String? note,
//     String? imagePath,
//   }) async {
//     try {
//       final formData = FormData.fromMap({
//         if (name != null) 'name': name,
//         if (email != null) 'email': email,
//         if (phone2 != null) 'phone_2': phone2,
//         if (stateId != null) 'state_id': stateId,
//         if (cityId != null) 'city_id': cityId,
//         if (street != null) 'street': street,
//         if (home != null) 'home': home,
//         if (flat != null) 'flat': flat,
//         if (note != null) 'note': note,
//         if (imagePath != null)
//           'image': await MultipartFile.fromFile(
//             imagePath,
//             filename: imagePath.split('/').last,
//           ),
//       });

//       final Response resp = await api.dio.post(
//         'https://uat-api.gomlamasr.com/api/customer/update-profile',
//         data: formData,
//         queryParameters: {'db': 'pro'},
//         options: Options(
//           headers: {
//             'Accept': 'application/json',
//             'Authorization': 'Bearer $token',
//           },
//         ),
//       );

//       print('✅ Update Profile Success: ${resp.data}');

//       if (resp.data is Map<String, dynamic>) {
//         return Map<String, dynamic>.from(resp.data);
//       }
//       throw Exception('Unexpected response format');
//     } on DioException catch (e) {
//       print('❌ Update Profile DioException: ${e.response?.data}');
//       return _handleDioError(e);
//     } catch (e) {
//       return {'error': e.toString()};
//     }
//   }

//   // ✅ NEW - تغيير المتجر الحالي على السيرفر
//   Future<Map<String, dynamic>> changeShop({
//     required String token,
//     required int shopeId,
//     int? shopeNawId,
//   }) async {
//     try {
//       final payload = {
//         'shope_id': shopeId,
//         if (shopeNawId != null) 'shope_naw_id': shopeNawId,
//       };

//       final Response resp = await api.dio.post(
//         'https://uat-api.gomlamasr.com/api/customer/change-shop',
//         data: payload,
//         queryParameters: {'db': 'pro'},
//         options: Options(
//           headers: {
//             'Accept': 'application/json',
//             'Authorization': 'Bearer $token',
//           },
//         ),
//       );

//       print('✅ Change Shop Success: ${resp.data}');

//       if (resp.data is Map<String, dynamic>) {
//         return Map<String, dynamic>.from(resp.data);
//       }
//       throw Exception('Unexpected response format');
//     } on DioException catch (e) {
//       print('❌ Change Shop DioException: ${e.response?.data}');
//       return _handleDioError(e);
//     } catch (e) {
//       return {'error': e.toString()};
//     }
//   }

//   // ✅ NEW - Logout على السيرفر
//   Future<Map<String, dynamic>> logoutOnServer({required String token}) async {
//     try {
//       final Response resp = await api.dio.post(
//         'https://uat-api.gomlamasr.com/api/customer/logout',
//         queryParameters: {'db': 'pro'},
//         options: Options(
//           headers: {
//             'Accept': 'application/json',
//             'Authorization': 'Bearer $token',
//           },
//         ),
//       );

//       if (resp.data is Map<String, dynamic>) {
//         return Map<String, dynamic>.from(resp.data);
//       }
//       return {'message': 'تم تسجيل الخروج'};
//     } on DioException catch (e) {
//       return _handleDioError(e);
//     } catch (e) {
//       return {'error': e.toString()};
//     }
//   }

//   Future<CustomerDto?> fetchCustomerById({
//     required int customerId,
//     required int storeId,
//   }) async {
//     try {
//       if (api != null && api.dio != null) {
//         final Response resp = await api.dio.get(
//           'https://uat-api.gomlamasr.com/api/store/$storeId/customers/$customerId',
//           queryParameters: {'db': 'pro'},
//         );
//         final data = resp.data;
//         final customerJson =
//             (data is Map && data['data'] != null) ? data['data'] : data;
//         if (customerJson is Map<String, dynamic>) {
//           return CustomerDto.fromJson(customerJson);
//         }
//         if (customerJson is Map) {
//           return CustomerDto.fromJson(Map<String, dynamic>.from(customerJson));
//         }
//         return null;
//       }
//       throw Exception('ApiImpl does not expose dio');
//     } on DioException catch (_) {
//       return null;
//     } catch (_) {
//       return null;
//     }
//   }

//   // ✅ Helper - توحيد طريقة معالجة أخطاء Dio
//   Map<String, dynamic> _handleDioError(DioException e) {
//     if (e.response?.data != null) {
//       try {
//         return Map<String, dynamic>.from(e.response!.data);
//       } catch (_) {
//         return {'error': e.response?.data.toString()};
//       }
//     }
//     return {'error': e.message ?? 'Network error'};
//   }
// }
