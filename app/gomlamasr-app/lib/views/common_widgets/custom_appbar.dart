import 'package:flutter/material.dart';
import 'package:get/get.dart';

class CustomAppBar extends StatelessWidget implements PreferredSizeWidget {
  final String title;
  final Color backgroundColor;
  final Color textColor;
  final bool centerTitle;
  final double bottomHeight;
  final double borderRadius;
  final bool showBackButton; // لإظهار زر العودة
  final double? elevation;
  final Color? shadowColor;
  final List<Widget>? actions;

  const CustomAppBar({
    Key? key,
    required this.title,
    this.backgroundColor = Colors.blue,
    this.textColor = Colors.white,
    this.centerTitle = true,
    this.bottomHeight = 0.0,
    this.borderRadius = 0.0,
    this.showBackButton = true, // افتراضيًا يظهر
    this.elevation,
    this.shadowColor,
    this.actions,
  }) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return AppBar(
      title: Text(
        title.tr,
        style: TextStyle(color: textColor),
      ),
      backgroundColor: backgroundColor,
      iconTheme: IconThemeData(color: textColor),
      centerTitle: centerTitle,
      actions: actions,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(
          bottom: Radius.circular(borderRadius),
        ),
      ),
      bottom: PreferredSize(
        preferredSize: Size.fromHeight(bottomHeight),
        child: SizedBox(),
      ),
      leading: showBackButton
          ? IconButton(
              icon: Icon(Icons.arrow_back, color: textColor),
              onPressed: () => Get.back(),
            )
          : null,
      elevation: elevation ?? 0,
      shadowColor: shadowColor ?? Colors.black54,
    );
  }

  @override
  Size get preferredSize => Size.fromHeight(kToolbarHeight + bottomHeight);
}
