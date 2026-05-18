import 'package:get/get.dart';
import 'package:dio/dio.dart';
import 'package:gomlamasr/domain/registrationViewModel.dart';
import 'package:gomlamasr/models/dto/state.dart';

class LocationViewModel extends GetxController {
  var states = <StateDto>[].obs;
  var loading = false.obs;
  var error = ''.obs;

  Future<void> fetchStates() async {
    loading.value = true;
    error.value = '';

    try {
      final response = await Dio().get(
        'https://uat-api.gomlamasr.com/api/cities',
        queryParameters: {
          'db': Environment.environment == 'uat' ? 'pro' : 'uat',
        },
      );

      if (response.data['status'] == 'success') {
        states.value = (response.data['data'] as List)
            .map((e) => StateDto.fromMap(e))
            .toList();
      } else {
        error.value = 'فشل في تحميل المحافظات';
      }
    } catch (e) {
      error.value = e.toString();
    } finally {
      loading.value = false;
    }
  }

  // Future<void> fetchStates() async {
  //   loading.value = true;
  //   error.value = '';
  //   try {
  //     final response =
  //         await Dio().get('https://uat-api.gomlamasr.com/api/cities?db=pro');
  //     if (response.data['status'] == 'success') {
  //       states.value = (response.data['data'] as List)
  //           .map((e) => StateDto.fromMap(e))
  //           .toList();
  //     } else {
  //       error.value = 'فشل في تحميل المحافظات';
  //     }
  //   } catch (e) {
  //     error.value = e.toString();
  //   } finally {
  //     loading.value = false;
  //   }
  // }
}
