import 'package:get/get.dart';
import 'package:gomlamasr/domain/locationViewModel.dart';
import 'package:gomlamasr/models/dto/area.dart';
import 'package:gomlamasr/models/dto/city.dart';
import 'package:gomlamasr/models/dto/state.dart';
import 'package:gomlamasr/models/source/local/location_filter_storage.dart';

// ── LocationFilterViewModel ────────────────────────────────────────────────
class LocationFilterViewModel extends GetxController {
  LocationViewModel get _locationVM => Get.find<LocationViewModel>();

  final selectedState = Rxn<StateDto>();
  final selectedCity = Rxn<CityDto>();
  final selectedArea = Rxn<AreaDto>();
  final areas = <AreaDto>[].obs;
  final filterLabel = ''.obs;
  final hasFilter = false.obs;

  @override
  void onInit() {
    super.onInit();
  }

  List<StateDto> get states => _locationVM.states;
  bool get isLoading => _locationVM.loading.value;

  Future<void> loadStatesIfNeeded() async {
    if (_locationVM.states.isEmpty) {
      await _locationVM.fetchStates();
    }
  }

  void onStateSelected(StateDto state) {
    selectedState.value = state;
    selectedCity.value = null;
    selectedArea.value = null;
    areas.clear();
  }

  void onCitySelected(CityDto city) {
    selectedCity.value = city;
    selectedArea.value = null;
    areas.clear();
  }

  void onAreaSelected(AreaDto area) {
    selectedArea.value = area;
  }

  Future<void> applyFilter(LocationFilterStorage storage) async {
    final area = selectedArea.value;
    final city = selectedCity.value;
    final state = selectedState.value;

    if (area != null && city != null && state != null) {
      await storage.saveStateFilter(id: state.id, name: state.nameAr);
      await storage.saveCityFilter(id: city.id, name: city.nameAr);
      await storage.saveAreaFilter(id: area.id, name: area.name);
      filterLabel.value = area.name;
      hasFilter.value = true;
    } else if (city != null && state != null) {
      await storage.saveStateFilter(id: state.id, name: state.nameAr);
      await storage.saveCityFilter(id: city.id, name: city.nameAr);
      filterLabel.value = city.nameAr;
      hasFilter.value = true;
    } else if (state != null) {
      await storage.saveStateFilter(id: state.id, name: state.nameAr);
      filterLabel.value = state.nameAr;
      hasFilter.value = true;
    }
  }

  Future<void> clearFilter(LocationFilterStorage storage) async {
    await storage.clearFilter();
    selectedState.value = null;
    selectedCity.value = null;
    selectedArea.value = null;
    areas.clear();
    filterLabel.value = '';
    hasFilter.value = false;
  }

  Future<void> loadFromStorage(LocationFilterStorage storage) async {
    if (storage.hasFilter) {
      hasFilter.value = true;
      filterLabel.value = storage.displayLabel;
    }
  }
}

// import 'package:get/get.dart';
// import 'package:gomlamasr/domain/locationViewModel.dart';
// import 'package:gomlamasr/models/dto/city.dart';
// import 'package:gomlamasr/models/dto/state.dart';
// import 'package:gomlamasr/models/source/local/location_filter_storage.dart';

// // ── نموذج بسيط للمنطقة (Area) ─────────────────────────────────────────────
// class AreaDto {
//   final int id;
//   final String name;

//   AreaDto({required this.id, required this.name});

//   factory AreaDto.fromMap(Map<String, dynamic> map) {
//     return AreaDto(
//       id: map['id'],
//       name: map['name'] ?? map['name_ar'] ?? '',
//     );
//   }
// }

// // ── LocationFilterViewModel ────────────────────────────────────────────────
// class LocationFilterViewModel extends GetxController {
//   LocationViewModel get _locationVM => Get.find<LocationViewModel>();

//   final selectedState = Rxn<StateDto>();
//   final selectedCity = Rxn<CityDto>();
//   final selectedArea = Rxn<AreaDto>();
//   final areas = <AreaDto>[].obs;
//   final filterLabel = ''.obs;
//   final hasFilter = false.obs;

//   @override
//   void onInit() {
//     super.onInit();
//   }

//   // ── States list ───────────────────────────────────────────
//   List<StateDto> get states => _locationVM.states;
//   bool get isLoading => _locationVM.loading.value;

//   Future<void> loadStatesIfNeeded() async {
//     if (_locationVM.states.isEmpty) {
//       await _locationVM.fetchStates();
//     }
//   }

//   // ── عند اختيار محافظة ─────────────────────────────────────
//   void onStateSelected(StateDto state) {
//     selectedState.value = state;
//     selectedCity.value = null;
//     selectedArea.value = null;
//     areas.clear();
//   }

//   // ── عند اختيار مدينة ──────────────────────────────────────
//   void onCitySelected(CityDto city) {
//     selectedCity.value = city;
//     selectedArea.value = null;
//     areas.clear();
//   }

//   // ── عند اختيار منطقة ──────────────────────────────────────
//   void onAreaSelected(AreaDto area) {
//     selectedArea.value = area;
//   }

//   // ── تطبيق الفلتر ──────────────────────────────────────────
//   Future<void> applyFilter(LocationFilterStorage storage) async {
//     final area = selectedArea.value;
//     final city = selectedCity.value;
//     final state = selectedState.value;

//     if (area != null && city != null && state != null) {
//       await storage.saveStateFilter(id: state.id, name: state.nameAr);
//       await storage.saveCityFilter(id: city.id, name: city.nameAr);
//       await storage.saveAreaFilter(id: area.id, name: area.name);
//       filterLabel.value = area.name;
//       hasFilter.value = true;
//     } else if (city != null && state != null) {
//       await storage.saveStateFilter(id: state.id, name: state.nameAr);
//       await storage.saveCityFilter(id: city.id, name: city.nameAr);
//       filterLabel.value = city.nameAr;
//       hasFilter.value = true;
//     } else if (state != null) {
//       await storage.saveStateFilter(id: state.id, name: state.nameAr);
//       filterLabel.value = state.nameAr;
//       hasFilter.value = true;
//     }
//   }

//   // ── مسح الفلتر ────────────────────────────────────────────
//   Future<void> clearFilter(LocationFilterStorage storage) async {
//     await storage.clearFilter();
//     selectedState.value = null;
//     selectedCity.value = null;
//     selectedArea.value = null;
//     areas.clear();
//     filterLabel.value = '';
//     hasFilter.value = false;
//   }

//   // ── تحميل الفلتر المحفوظ من Storage ──────────────────────
//   Future<void> loadFromStorage(LocationFilterStorage storage) async {
//     if (storage.hasFilter) {
//       hasFilter.value = true;
//       filterLabel.value = storage.displayLabel;
//     }
//   }
// }
