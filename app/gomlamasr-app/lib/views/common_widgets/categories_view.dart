import 'package:flutter/material.dart';
// import 'package:get/get.dart';

// نموذج بيانات لكل كاتيجوري
class Category {
  final String imagePath;
  final String name;
  final bool isSelected;

  Category({
    required this.imagePath,
    required this.name,
    this.isSelected = false,
  });
}

// الكلاس الخاص بالتصنيف الواحد
class CategoriesView extends StatelessWidget {
  final String imagePath;
  final String catName;
  final bool isSelected;
  final VoidCallback onTap;

  const CategoriesView({
    Key? key,
    required this.imagePath,
    required this.catName,
    required this.isSelected,
    required this.onTap,
  }) : super(key: key);

  @override
  Widget build(BuildContext context) {
    final bool isNetwork = imagePath.startsWith('http');

    return GestureDetector(
      onTap: onTap,
      child: Column(
        children: [
          Container(
            width: 100,
            margin: const EdgeInsets.symmetric(vertical: 4, horizontal: 6),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(12),
              boxShadow: [
                BoxShadow(
                  color: const Color(0xFFDBDBDB).withOpacity(0.6),
                  blurRadius: 6,
                  offset: const Offset(0, 3),
                ),
              ],
            ),
            child: Padding(
              padding: const EdgeInsets.all(12.0),
              child: ClipRRect(
                borderRadius: BorderRadius.circular(12),
                child: isNetwork
                    ? Image.network(
                        imagePath,
                        fit: BoxFit.contain,
                        filterQuality: FilterQuality.low,
                        errorBuilder: (_, __, ___) => Image.asset(
                          'assets/images/organic.png',
                          fit: BoxFit.contain,
                        ),
                      )
                    : Image.asset(
                        imagePath,
                        fit: BoxFit.contain,
                      ),
              ),
            ),
          ),
          const SizedBox(height: 6),
          Text(
            catName,
            textAlign: TextAlign.center,
            style: TextStyle(
              fontWeight: FontWeight.w500,
              color: isSelected ? Theme.of(context).primaryColor : Colors.black,
            ),
          ),
        ],
      ),
    );
  }
}

// الصفحة اللي بتعرض كل التصنيفات
class CategoriesPage extends StatelessWidget {
  final List<Category> categories;

  const CategoriesPage({Key? key, required this.categories}) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Categories')),
      body: Padding(
        padding: const EdgeInsets.all(8.0),
        child: GridView.builder(
          itemCount: categories.length,
          gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
            crossAxisCount: 2, // عدد الأعمدة
            mainAxisSpacing: 8,
            crossAxisSpacing: 8,
            childAspectRatio: 0.85, // ضبط ارتفاع/عرض العنصر
          ),
          itemBuilder: (context, index) {
            final cat = categories[index];
            return CategoriesView(
              imagePath: cat.imagePath,
              catName: cat.name,
              isSelected: cat.isSelected,
              onTap: () {
                // هنا ممكن تضيف منطق تغيير الحالة
                print('Tapped on ${cat.name}');
              },
            );
          },
        ),
      ),
    );
  }
}

// import 'package:flutter/material.dart';
// import 'package:get/get.dart';

// class CategoriesView extends StatelessWidget {
//   final String imagePath; // رابط إنترنت أو asset
//   final String catName;
//   final bool isSelected;
//   final VoidCallback onTap;

//   const CategoriesView({
//     Key? key,
//     required this.imagePath,
//     required this.catName,
//     required this.isSelected,
//     required this.onTap,
//   }) : super(key: key);

//   @override
//   Widget build(BuildContext context) {
//     final bool isNetwork = imagePath.startsWith('http');

//     return GestureDetector(
//       onTap: onTap,
//       child: Column(
//         children: [
//           // البوكس الأبيض مع الصورة
//           Container(
//             width: 100,
//             margin: const EdgeInsets.symmetric(vertical: 4, horizontal: 6),
//             decoration: BoxDecoration(
//               color: Colors.white,
//               borderRadius: BorderRadius.circular(12),
//               boxShadow: [
//                 BoxShadow(
//                   color: const Color(0xFFDBDBDB).withOpacity(0.6),
//                   blurRadius: 6,
//                   offset: const Offset(0, 3),
//                 ),
//               ],
//             ),
//             child: Padding(
//               padding: const EdgeInsets.all(12.0),
//               child: ClipRRect(
//                 borderRadius: BorderRadius.circular(12),
//                 child: isNetwork
//                     ? Image.network(
//                         imagePath,
//                         fit: BoxFit.contain,
//                         filterQuality: FilterQuality.low,
//                         errorBuilder: (_, __, ___) => Image.asset(
//                           'assets/images/organic.png',
//                           fit: BoxFit.contain,
//                         ),
//                       )
//                     : Image.asset(
//                         imagePath,
//                         fit: BoxFit.contain,
//                       ),
//               ),
//             ),
//           ),

//           // اسم الكاتيجوري تحت البوكس
//           const SizedBox(height: 6),
//           Text(
//             catName,
//             textAlign: TextAlign.center,
//             style: TextStyle(
//               fontWeight: FontWeight.w500,
//               color: isSelected ? Theme.of(context).primaryColor : Colors.black,
//             ),
//           ),
//         ],
//       ),
//     );
//   }
// }
