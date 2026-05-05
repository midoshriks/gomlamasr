import 'package:flutter/foundation.dart';
import 'package:gomlamasr/models/dto/categorie.dart';
import 'package:shared_preferences/shared_preferences.dart';

const cachedCategorieListKey = 'CACHED_CATEGORIE_LIST';
const cachedProductKey = 'CACHED_PRODUCT';

abstract class CategorieLocalStorage {
  Future<bool> saveCategorieList({
    required List<Categorie> list,
  });
  List<Categorie> loadCategorieList();
  Categorie? loadCategorieById({required BigInt id});
  Future<bool> clearCategorieCache();
}

class CategorieLocalStorageImpl implements CategorieLocalStorage {
  final SharedPreferences _sharedPref;

  CategorieLocalStorageImpl({
    required SharedPreferences sharedPreferences,
  }) : _sharedPref = sharedPreferences;

  @override
  List<Categorie> loadCategorieList() {
    final jsonList = _sharedPref.getStringList(cachedCategorieListKey);

    return jsonList != null
        ? jsonList.map((e) => Categorie.fromRawJson(e)).toList()
        : [];
  }

  @override
  Future<bool> saveCategorieList({
    required List<Categorie> list,
  }) {
    final jsonList = list.map((e) => e.toRawJson()).toList();
    return _sharedPref.setStringList(cachedCategorieListKey, jsonList);
  }

  @override
  Categorie? loadCategorieById({required BigInt id}) {
    final list = loadCategorieList();
    try {
      return list.firstWhere((categorie) => categorie.id == id);
    } catch (e) {
      return null;
    }
  }

  Future<bool> clearCategorieCache() async {
    return await _sharedPref.remove(cachedCategorieListKey);
  }
}

// The following code appears to be outside of any class and references undefined variables.
// To fix the error, you should move these methods into a class and define the required variables.
// Here is an example of how you might structure it:

class CategorieRepository {
  final CategorieLocalStorage _localStorage;
  final dynamic _api; // Replace dynamic with the actual type of your API

  CategorieRepository({
    required CategorieLocalStorage localStorage,
    required dynamic api, // Replace dynamic with the actual type
  })  : _localStorage = localStorage,
        _api = api;

  @visibleForTesting
  static String getKeyToPage(int page) {
    return '${cachedCategorieListKey}_$page';
  }

  Future<List<Categorie>> getAllCategorieList() async {
    final cachedList = _localStorage.loadCategorieList();
    if (cachedList.isNotEmpty) {
      return cachedList;
    }

    final fetchedList = await _api.loadCategorieList();
    await _localStorage.saveCategorieList(list: fetchedList);

    return fetchedList;
  }

  Future<bool> clearCategorieCache() async {
    return await _localStorage.clearCategorieCache();
  }
}
