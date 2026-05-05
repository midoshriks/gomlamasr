import 'package:gomlamasr/models/dto/categorie.dart';
import 'package:gomlamasr/models/source/local/categorie_local_storage.dart';
import 'package:gomlamasr/models/source/remote/api.dart';

class CategorieRepositoryImpl implements CategorieRepository {
  final Api _api;
  final CategorieLocalStorage _localStorage;

  CategorieRepositoryImpl({
    required Api api,
    required CategorieLocalStorage localStorage,
  })  : _api = api,
        _localStorage = localStorage;

  // @override
  // Future<List<Categorie>> getAllCategorieList({required int page}) async {
  //   final cachedList = _localStorage.loadCategorieList();
  //   // print("cachedList : ${cachedList.isNotEmpty}");
  //   if (cachedList.isNotEmpty) {
  //     return cachedList;
  //   }

  //   final fetchedList = await _api.loadCategorieList(page: page);
  //   await _localStorage.saveCategorieList(list: fetchedList);

  //   return fetchedList;
  // }

// ✅ CategorieRepositoryImpl — نفس التعديل
  @override
  Future<List<Categorie>> getAllCategorieList({
    required int page,
    bool forceRefresh = false, // ← أضف
  }) async {
    if (!forceRefresh) {
      // ← أضف الشرط ده
      final cachedList = _localStorage.loadCategorieList();
      if (cachedList.isNotEmpty) {
        return cachedList;
      }
    }

    await _localStorage.clearCategorieCache(); // ← امسح الكاش القديم
    final fetchedList = await _api.loadCategorieList(page: page);
    await _localStorage.saveCategorieList(list: fetchedList);
    return fetchedList;
  }

  @override
  Future<Categorie?> getCategorieByid({required BigInt id}) async {
    final cachedCategorie = _localStorage
        .loadCategorieList()
        .where((categorie) => categorie.id == id)
        .cast<Categorie?>()
        .firstOrNull;
    if (cachedCategorie != null) {
      return cachedCategorie;
    }

    final fetchedCategorie = await _api.loadCategorieById(id: id);
    final currentList = _localStorage.loadCategorieList();
    currentList.add(fetchedCategorie);
    await _localStorage.saveCategorieList(list: currentList);
    return fetchedCategorie;
  }
}

abstract class CategorieRepository {
//   Future<List<Categorie>> getAllCategorieList({required int page});
  Future<List<Categorie>> getAllCategorieList({
    required int page,
    bool forceRefresh = false, // ← أضف
  });
  Future<Categorie?> getCategorieByid({required BigInt id});
}
