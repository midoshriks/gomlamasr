import 'package:shared_preferences/shared_preferences.dart';

/// يحفظ ويقرأ اختيار فلتر الموقع (محافظة / مدينة / منطقة)
/// بديل الـ Cookies اللي بتستخدمها في الويب
class LocationFilterStorage {
  static const _keySelectedType =
      'filter_selected_type'; // 'state' | 'city' | 'area'
  static const _keyStateId = 'filter_state_id';
  static const _keyStateName = 'filter_state_name';
  static const _keyCityId = 'filter_city_id';
  static const _keyCityName = 'filter_city_name';
  static const _keyAreaId = 'filter_area_id';
  static const _keyAreaName = 'filter_area_name';

  final SharedPreferences _prefs;

  LocationFilterStorage(this._prefs);

  // ── Getters ──────────────────────────────────────────────

  String? get selectedType => _prefs.getString(_keySelectedType);
  int? get stateId => _prefs.getInt(_keyStateId);
  String? get stateName => _prefs.getString(_keyStateName);
  int? get cityId => _prefs.getInt(_keyCityId);
  String? get cityName => _prefs.getString(_keyCityName);
  int? get areaId => _prefs.getInt(_keyAreaId);
  String? get areaName => _prefs.getString(_keyAreaName);

  bool get hasFilter => selectedType != null;

  /// اسم الموقع المختار للعرض في الـ UI (مثلاً "القاهرة" أو "مدينة نصر")
  String get displayLabel {
    switch (selectedType) {
      case 'state':
        return stateName ?? '';
      case 'city':
        return cityName ?? '';
      case 'area':
        return areaName ?? '';
      default:
        return '';
    }
  }

  // ── Setters ──────────────────────────────────────────────

  Future<void> saveStateFilter({required int id, required String name}) async {
    await _prefs.setString(_keySelectedType, 'state');
    await _prefs.setInt(_keyStateId, id);
    await _prefs.setString(_keyStateName, name);
    // مسح المستويات التحت
    await _prefs.remove(_keyCityId);
    await _prefs.remove(_keyCityName);
    await _prefs.remove(_keyAreaId);
    await _prefs.remove(_keyAreaName);
  }

  Future<void> saveCityFilter({required int id, required String name}) async {
    await _prefs.setString(_keySelectedType, 'city');
    await _prefs.setInt(_keyCityId, id);
    await _prefs.setString(_keyCityName, name);
    // مسح المنطقة
    await _prefs.remove(_keyAreaId);
    await _prefs.remove(_keyAreaName);
  }

  Future<void> saveAreaFilter({required int id, required String name}) async {
    await _prefs.setString(_keySelectedType, 'area');
    await _prefs.setInt(_keyAreaId, id);
    await _prefs.setString(_keyAreaName, name);
  }

  Future<void> clearFilter() async {
    await _prefs.remove(_keySelectedType);
    await _prefs.remove(_keyStateId);
    await _prefs.remove(_keyStateName);
    await _prefs.remove(_keyCityId);
    await _prefs.remove(_keyCityName);
    await _prefs.remove(_keyAreaId);
    await _prefs.remove(_keyAreaName);
  }

  /// بيرجع الـ query params اللي هتتبعت للـ API — نفس منطق الويب
  Map<String, dynamic> toQueryParams() {
    final type = selectedType;
    if (type == null) return {};

    switch (type) {
      case 'state':
        final id = stateId;
        return id != null ? {'selected_type': 'state', 'state_id': id} : {};
      case 'city':
        final id = cityId;
        return id != null ? {'selected_type': 'city', 'city_id': id} : {};
      case 'area':
        final id = areaId;
        return id != null ? {'selected_type': 'area', 'area_id': id} : {};
      default:
        return {};
    }
  }
}
