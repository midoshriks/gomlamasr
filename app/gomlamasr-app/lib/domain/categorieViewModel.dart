import 'package:flutter/cupertino.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/models/dto/categorie.dart';
import 'package:gomlamasr/models/categorie_repo_Impl.dart';
import 'package:gomlamasr/utils/myStates.dart';

class CategorieViewModel extends GetxController {
  final CategorieRepository _categoryRepository;

  CategorieViewModel({required CategorieRepository categoryRepositoryImpl})
      : _categoryRepository = categoryRepositoryImpl;

  final Rx<MyState> _currentState = MyState().obs;
  MyState get currentState => _currentState.value;

  final RxList<Categorie> _categoryList = <Categorie>[].obs;
  List<Categorie> get categoryList => _categoryList;

  final RxInt page = 1.obs;
  static final ScrollController scrollController = ScrollController();

  bool _isLoadingMore = false;
  bool _isInitialLoaded = false;

  /// 🧭 تحميل أول مرة فقط
  Future<void> loadInitialCategories() async {
    if (_isInitialLoaded) return;
    _isInitialLoaded = true;
    await getAllCategories(clearOld: true);
  }

  /// 🧹 تحميل الكاتيجوريز (تقدر تختار تمسح القديم أو لأ)
  Future<void> getAllCategories({bool clearOld = false}) async {
    if (clearOld) {
      page.value = 1;
      _categoryList.clear();
    }

    _currentState.value = LoadingState();

    try {
      final list =
          await _categoryRepository.getAllCategorieList(page: page.value);

      print('Fetched categories (page ${page.value}): ${list.length}');

      if (list.isEmpty) {
        _currentState.value = FailureState('No categories found');
      } else {
        if (page.value == 1) {
          _categoryList.assignAll(list);
        } else {
          // تأكد إننا ما نكرر العناصر
          final newItems = list.where(
            (cat) => !_categoryList.any((c) => c.id == cat.id),
          );
          _categoryList.addAll(newItems);
        }

        _currentState.value = LoadedState(_categoryList);
      }
    } catch (e) {
      _currentState.value = FailureState('Error: $e');
    }
  }

  /// 🔄 تحديث الصفحة بالكامل (Reload)
  // Future<void> refreshCategories() async {
  //   page.value = 1;
  //   await getAllCategories(clearOld: true);
  // }

  // ✅ بعد
  Future<void> refreshCategories() async {
    _isInitialLoaded = false;
    page.value = 1;
    _categoryList.clear();
    _currentState.value = LoadingState();
    try {
      final list = await _categoryRepository.getAllCategorieList(
        page: 1,
        forceRefresh: true, // ← المهم
      );
      print('Refreshed categories: ${list.length}');
      if (list.isEmpty) {
        _currentState.value = FailureState('No categories found');
      } else {
        _categoryList.assignAll(list);
        _currentState.value = LoadedState(_categoryList);
      }
    } catch (e) {
      _currentState.value = FailureState('Error: $e');
    }
  }

  /// 📜 تحميل المزيد عند التمرير للأسفل
  Future<void> loadMoreCategories() async {
    if (_isLoadingMore || _currentState.value is LoadingState) return;

    _isLoadingMore = true;
    page.value++;

    try {
      final more =
          await _categoryRepository.getAllCategorieList(page: page.value);

      if (more.isNotEmpty) {
        final newItems =
            more.where((cat) => !_categoryList.any((c) => c.id == cat.id));
        _categoryList.addAll(newItems);
        _currentState.value = LoadedState(_categoryList);
      }
    } catch (e) {
      _currentState.value = FailureState('Error while loading more: $e');
    } finally {
      _isLoadingMore = false;
    }
  }

  @override
  void onInit() {
    super.onInit();
    loadInitialCategories();

    scrollController.addListener(() async {
      if (scrollController.position.pixels >=
              scrollController.position.maxScrollExtent - 200 &&
          !_isLoadingMore) {
        await loadMoreCategories();
      }
    });
  }

  @override
  void onClose() {
    _currentState.close();
    scrollController.dispose();
    super.onClose();
  }
}

// ==================================================================

// import 'package:flutter/cupertino.dart';
// import 'package:get/get.dart';
// import 'package:gomlamasr/models/dto/categorie.dart';
// import 'package:gomlamasr/models/categorie_repo_Impl.dart';
// import 'package:gomlamasr/utils/myStates.dart';

// class CategorieViewModel extends GetxController {
//   final CategorieRepository _categoryRepository;
//   CategorieViewModel({required CategorieRepository categoryRepositoryImpl})
//       : _categoryRepository = categoryRepositoryImpl;

//   final Rx<MyState> _currentState = MyState().obs;
//   MyState get currentState => _currentState.value;

//   final RxList<Categorie> _categoryList = <Categorie>[].obs;
//   List<Categorie> get categoryList => _categoryList.toList();

//   final RxInt page = 1.obs;
//   static final ScrollController scrollController = ScrollController();
//   bool _isLoadingMore = false;

//   Future<void> getAllCategories() async {
//     _currentState.value = LoadingState();
//     try {
//       final list =
//           await _categoryRepository.getAllCategorieList(page: page.value);
//       print('Fetched categories: $list');
//       if (list.isEmpty) {
//         _currentState.value = FailureState('No categories found');
//       } else {
//         _categoryList.assignAll(list);
//         _currentState.value = LoadedState(list);
//       }
//     } catch (e) {
//       _currentState.value = FailureState('Error: $e');
//     }
//   }

//   @override
//   void onInit() {
//     super.onInit();
//     getAllCategories();

//     scrollController.addListener(() async {
//       if (scrollController.position.maxScrollExtent ==
//               scrollController.offset &&
//           page.value < 11 &&
//           _currentState.value is LoadedState &&
//           !_isLoadingMore) {
//         _isLoadingMore = true;
//         page.value++;
//         try {
//           final more =
//               await _categoryRepository.getAllCategorieList(page: page.value);
//           if (more.isNotEmpty) {
//             final updated = [..._categoryList, ...more];
//             _categoryList.assignAll(updated);
//             _currentState.value = LoadedState(updated);
//           }
//         } catch (e) {
//           _currentState.value = FailureState('Error while loading more: $e');
//         } finally {
//           _isLoadingMore = false;
//         }
//       }
//     });
//   }

//   @override
//   void onClose() {
//     _currentState.close();
//     scrollController.dispose();
//     super.onClose();
//   }
// }
