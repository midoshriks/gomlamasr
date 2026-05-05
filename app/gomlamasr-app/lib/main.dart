import 'package:flutter/material.dart';
import 'package:gomlamasr/lang/translations.dart' show MyTranslations;
import 'package:gomlamasr/utils/routes.dart';
import 'package:gomlamasr/utils/helper.dart';
import 'package:gomlamasr/utils/myTheme.dart';
import 'package:animated_theme_switcher/animated_theme_switcher.dart';
import 'package:get/get.dart';

// use uat branch
Future<void> main() async {
  WidgetsFlutterBinding.ensureInitialized();
  await initDependencies();
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({Key? key}) : super(key: key);
  @override
  Widget build(BuildContext context) {
    return ThemeProvider(
        initTheme: AppThemes.lightTheme1,
        builder: (context, myTheme) {
          return GetMaterialApp(
            title: 'Gomla Masr'.tr,
            debugShowCheckedModeBanner: false,
            translations: MyTranslations(), // الترجمة
            locale: Locale('ar'), // اللغة الافتراضية
            fallbackLocale: Locale('en'),
            theme: myTheme,
            initialRoute: "/splash",
            getPages: MyRoutes.pages,
          );
        });
  }
}
