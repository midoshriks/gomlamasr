import 'package:flutter/cupertino.dart';
import 'package:flutter/material.dart';
import 'package:badges/badges.dart' as badges;
import 'package:get/get.dart';
import 'package:gomlamasr/domain/cartViewModel.dart';

class AppBottomNavigation extends StatelessWidget {
  final int currentIndex;
  final Function(int) onTap;

  const AppBottomNavigation({
    Key? key,
    required this.currentIndex,
    required this.onTap,
  }) : super(key: key);

  @override
  Widget build(BuildContext context) {
    final ShoppingCartViewModel shoppingCart =
        Get.find<ShoppingCartViewModel>();

    return BottomNavigationBar(
      currentIndex: currentIndex,
      onTap: onTap,
      type: BottomNavigationBarType.fixed,
      items: [
        _buildBottomNavigationBarItem(
            currentIndex == 0 ? Icons.home_rounded : Icons.home_outlined,
            "Home"),
        _buildBottomNavigationBarItem(
            currentIndex == 1
                ? CupertinoIcons.cube_box_fill
                : CupertinoIcons.cube_box,
            "Categories"),
        _buildCartNavigationBarItem(shoppingCart),
        _buildBottomNavigationBarItem(
            currentIndex == 3 ? Icons.settings : Icons.settings_outlined,
            "Settings"),
      ],
    );
  }

  BottomNavigationBarItem _buildBottomNavigationBarItem(
      IconData icon, String label) {
    return BottomNavigationBarItem(
      icon: Icon(icon),
      label: label,
    );
  }

  BottomNavigationBarItem _buildCartNavigationBarItem(
      ShoppingCartViewModel shoppingCart) {
    return BottomNavigationBarItem(
      icon: StreamBuilder<int>(
        stream: shoppingCart.cartUpdates,
        builder: (context, snapshot) {
          final int cartUpdates = snapshot.data ?? 0;

          return cartUpdates > 0
              ? badges.Badge(
                  badgeContent: Text(
                    cartUpdates.toString(),
                    style: TextStyle(color: Colors.white),
                  ),
                  position: badges.BadgePosition.topEnd(top: -10, end: -10),
                  child: Icon(Icons.shopping_cart_rounded),
                )
              : const Icon(Icons.shopping_cart_outlined);
        },
      ),
      label: "Cart",
    );
  }
}
