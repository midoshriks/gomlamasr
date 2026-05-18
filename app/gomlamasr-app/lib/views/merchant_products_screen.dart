import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/constants/assets.dart';
import 'package:gomlamasr/domain/productViewModel.dart';
import 'package:gomlamasr/models/dto/product.dart';
import 'package:gomlamasr/views/common_widgets/custom_appbar.dart';
import 'package:gomlamasr/views/common_widgets/loading_indicator.dart';
import 'package:gomlamasr/views/common_widgets/vegetable_card.dart';

class MerchantProductsScreen extends StatefulWidget {
  const MerchantProductsScreen({Key? key}) : super(key: key);

  @override
  State<MerchantProductsScreen> createState() => _MerchantProductsScreenState();
}

class _MerchantProductsScreenState extends State<MerchantProductsScreen> {
  final ProductViewModel productViewModel = Get.find<ProductViewModel>();

  late final int merchantId;
  late final String merchantName;

  final RxList<Product> products = <Product>[].obs;
  final RxBool isLoading = true.obs;
  final RxBool isLoadingMore = false.obs;
  final RxBool hasMore = true.obs;
  int _page = 1;

  final ScrollController _scrollController = ScrollController();

  @override
  void initState() {
    super.initState();

    final args = Get.arguments as Map<String, dynamic>;
    merchantId = args['merchant_id'] as int;
    merchantName = args['merchant_name'] as String? ?? 'التاجر';

    _loadProducts();

    _scrollController.addListener(() {
      if (_scrollController.position.pixels >=
              _scrollController.position.maxScrollExtent - 200 &&
          !isLoadingMore.value &&
          hasMore.value) {
        _loadMore();
      }
    });
  }

  Future<void> _loadProducts() async {
    isLoading.value = true;
    _page = 1;
    hasMore.value = true;

    final result = await productViewModel.getMerchantProducts(
      merchantId: merchantId,
      page: _page,
    );

    products.assignAll(result);
    if (result.length < 18) hasMore.value = false;
    isLoading.value = false;
  }

  Future<void> _loadMore() async {
    isLoadingMore.value = true;
    _page++;

    final result = await productViewModel.getMerchantProducts(
      merchantId: merchantId,
      page: _page,
    );

    products.addAll(result);
    if (result.length < 18) hasMore.value = false;
    isLoadingMore.value = false;
  }

  @override
  void dispose() {
    _scrollController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle(
        statusBarColor: Get.theme.primaryColor,
        statusBarIconBrightness: Brightness.light,
      ),
      child: SafeArea(
        child: Scaffold(
          backgroundColor: Get.theme.colorScheme.onBackground,
          appBar: CustomAppBar(
            title: merchantName,
            backgroundColor: Get.theme.colorScheme.background,
            textColor: Colors.black87,
            centerTitle: true,
            bottomHeight: 0,
            borderRadius: 0,
            showBackButton: true,
            elevation: 4.0,
            shadowColor: const Color(0xFFDBDBDB),
          ),
          body: Obx(() {
            if (isLoading.value) {
              return LoadingIndicator(width: 34, height: 34);
            }

            if (products.isEmpty) {
              return Center(
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    Image.asset(Assets.imagesEmptyList, scale: 4),
                    const SizedBox(height: 16),
                    Text(
                      'لا توجد منتجات لهذا التاجر',
                      style: TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.w600,
                        color: Colors.grey[700],
                      ),
                    ),
                    const SizedBox(height: 8),
                    ElevatedButton(
                      onPressed: _loadProducts,
                      style: ElevatedButton.styleFrom(
                        backgroundColor: Get.theme.primaryColor,
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(25),
                        ),
                      ),
                      child: const Text(
                        'إعادة المحاولة',
                        style: TextStyle(color: Colors.white),
                      ),
                    ),
                  ],
                ),
              );
            }

            return Padding(
              padding: const EdgeInsets.all(16.0),
              child: Column(
                children: [
                  Expanded(
                    child: GridView.builder(
                      controller: _scrollController,
                      gridDelegate:
                          const SliverGridDelegateWithFixedCrossAxisCount(
                        crossAxisCount: 2,
                        crossAxisSpacing: 8,
                        mainAxisSpacing: 8,
                        mainAxisExtent: 270,
                      ),
                      itemCount: products.length,
                      itemBuilder: (context, index) {
                        return VegetableCardWidget(product: products[index]);
                      },
                    ),
                  ),
                  if (isLoadingMore.value)
                    const Padding(
                      padding: EdgeInsets.all(12),
                      child: CircularProgressIndicator(),
                    ),
                ],
              ),
            );
          }),
        ),
      ),
    );
  }
}
