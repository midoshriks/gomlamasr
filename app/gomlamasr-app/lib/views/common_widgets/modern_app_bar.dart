import 'dart:ui';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:get/get.dart';

enum AppBarNavigationType {
  back,
  close,
  home,
}

class ModernAppBar extends StatefulWidget implements PreferredSizeWidget {
  final String title;
  final AppBarNavigationType navigationType;
  final List<Widget>? actions;
  final VoidCallback? onNavigationPressed;
  final Widget? customTitle;
  final bool centerTitle;
  final bool enableGlassmorphism;
  final bool enableGradient;

  const ModernAppBar({
    Key? key,
    required this.title,
    this.navigationType = AppBarNavigationType.back,
    this.actions,
    this.onNavigationPressed,
    this.customTitle,
    this.centerTitle = true,
    this.enableGlassmorphism = true,
    this.enableGradient = true,
  }) : super(key: key);

  @override
  State<ModernAppBar> createState() => _ModernAppBarState();

  @override
  Size get preferredSize => const Size.fromHeight(kToolbarHeight);
}

class _ModernAppBarState extends State<ModernAppBar>
    with TickerProviderStateMixin {
  late AnimationController _slideController;
  late AnimationController _fadeController;
  late Animation<Offset> _slideAnimation;
  late Animation<double> _fadeAnimation;

  // Cache color values to prevent recalculation
  bool _isFirstBuild = true;
  late bool _isDarkMode;
  late Color _glassmorphicColor;
  late Color _titleColor;
  late Color _iconColor;
  late Color _borderColor;
  late LinearGradient _gradientDecoration;
  late LinearGradient _buttonGradient;

  @override
  void initState() {
    super.initState();

    // Initialize theme-dependent values immediately
    _initializeColors();

    _slideController = AnimationController(
      duration: const Duration(milliseconds: 600),
      vsync: this,
      value: 1.0, // Start at end position to prevent flicker
    );
    _fadeController = AnimationController(
      duration: const Duration(milliseconds: 800),
      vsync: this,
      value: 1.0, // Start at full opacity to prevent flicker
    );

    _slideAnimation = Tween<Offset>(
      begin: const Offset(0, -0.5),
      end: Offset.zero,
    ).animate(CurvedAnimation(
      parent: _slideController,
      curve: Curves.easeOutCubic,
    ));

    _fadeAnimation = Tween<double>(
      begin: 0.0,
      end: 1.0,
    ).animate(CurvedAnimation(
      parent: _fadeController,
      curve: Curves.easeOut,
    ));

    // Use post-frame callback to start animations smoothly
    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (mounted) {
        _slideController.reset();
        _fadeController.reset();
        _slideController.forward();
        _fadeController.forward();
      }
    });
  }

  void _initializeColors() {
    _isDarkMode = Get.isDarkMode;

    _glassmorphicColor = _isDarkMode
        ? const Color(0xFF0F0F23).withOpacity(0.35)
        : const Color(0xFFFFFFFF).withOpacity(0.35);

    _titleColor = _isDarkMode
        ? const Color(0xFFFFFFFF).withOpacity(0.95)
        : const Color(0xFF1A202C);

    _iconColor = _isDarkMode
        ? const Color(0xFFFFFFFF).withOpacity(0.95)
        : const Color(0xFF667EEA);

    _borderColor = _isDarkMode
        ? const Color(0xFF667EEA).withOpacity(0.4)
        : const Color(0xFF667EEA).withOpacity(0.25);

    _gradientDecoration = LinearGradient(
      begin: Alignment.topLeft,
      end: Alignment.bottomRight,
      colors: _isDarkMode
          ? [
              const Color(0xFF0F0F23).withOpacity(0.95),
              const Color(0xFF1A1A2E).withOpacity(0.90),
              const Color(0xFF16213E).withOpacity(0.85),
              const Color(0xFF0F3460).withOpacity(0.92),
            ]
          : [
              const Color(0xFFFFFFFF).withOpacity(0.95),
              const Color(0xFFF0F8FF).withOpacity(0.90),
              const Color(0xFFE6F3FF).withOpacity(0.85),
              const Color(0xFFF5FAFF).withOpacity(0.92),
            ],
      stops: const [0.0, 0.3, 0.7, 1.0],
    );

    _buttonGradient = LinearGradient(
      begin: Alignment.topLeft,
      end: Alignment.bottomRight,
      colors: _isDarkMode
          ? [
              const Color(0xFF667EEA).withOpacity(0.8),
              const Color(0xFF764BA2).withOpacity(0.7),
              const Color(0xFF667EEA).withOpacity(0.6),
              const Color(0xFF5A67D8).withOpacity(0.85),
            ]
          : [
              const Color(0xFF667EEA).withOpacity(0.15),
              const Color(0xFF764BA2).withOpacity(0.12),
              const Color(0xFF5A67D8).withOpacity(0.18),
              const Color(0xFF667EEA).withOpacity(0.10),
            ],
      stops: const [0.0, 0.3, 0.7, 1.0],
    );
  }

  @override
  void dispose() {
    _slideController.dispose();
    _fadeController.dispose();
    super.dispose();
  }

  @override
  void didChangeDependencies() {
    super.didChangeDependencies();
    // Check if theme changed and update colors if needed
    final currentDarkMode = Get.isDarkMode;
    if (currentDarkMode != _isDarkMode) {
      _initializeColors();
    }
  }

  @override
  Widget build(BuildContext context) {
    // For first build, ensure we have the latest theme state
    if (_isFirstBuild) {
      _isFirstBuild = false;
      _initializeColors();
    }

    return SlideTransition(
      position: _slideAnimation,
      child: FadeTransition(
        opacity: _fadeAnimation,
        child: Container(
          decoration: widget.enableGradient
              ? BoxDecoration(gradient: _gradientDecoration)
              : null,
          child: widget.enableGlassmorphism
              ? _buildGlassmorphicAppBar()
              : _buildStandardAppBar(),
        ),
      ),
    );
  }

  Widget _buildGlassmorphicAppBar() {
    return ClipRRect(
      child: BackdropFilter(
        filter: ImageFilter.blur(sigmaX: 20, sigmaY: 20),
        child: Container(
          decoration: BoxDecoration(
            color: _glassmorphicColor,
            border: Border(
              bottom: BorderSide(
                color: _isDarkMode
                    ? const Color(0xFF667EEA).withOpacity(0.3)
                    : const Color(0xFF667EEA).withOpacity(0.2),
                width: 0.5,
              ),
            ),
          ),
          child: _buildAppBarContent(),
        ),
      ),
    );
  }

  Widget _buildStandardAppBar() {
    return AppBar(
      backgroundColor: Colors.transparent,
      elevation: 0,
      surfaceTintColor: Colors.transparent,
      systemOverlayStyle: SystemUiOverlayStyle(
        statusBarColor: Colors.transparent,
        statusBarIconBrightness:
            _isDarkMode ? Brightness.light : Brightness.dark,
      ),
      automaticallyImplyLeading: false,
      leading: _buildNavigationButton(),
      title: widget.customTitle ?? _buildTitle(),
      centerTitle: widget.centerTitle,
      actions: widget.actions,
    );
  }

  Widget _buildAppBarContent() {
    return AppBar(
      backgroundColor: Colors.transparent,
      elevation: 0,
      surfaceTintColor: Colors.transparent,
      systemOverlayStyle: SystemUiOverlayStyle(
        statusBarColor: Colors.transparent,
        statusBarIconBrightness:
            _isDarkMode ? Brightness.light : Brightness.dark,
      ),
      automaticallyImplyLeading: false,
      leading: _buildNavigationButton(),
      title: widget.customTitle ?? _buildTitle(),
      centerTitle: widget.centerTitle,
      actions: widget.actions,
    );
  }

  Widget _buildNavigationButton() {
    return Container(
      margin: const EdgeInsets.only(left: 12, top: 8, bottom: 8),
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          borderRadius: BorderRadius.circular(16),
          onTap: () {
            HapticFeedback.mediumImpact();
            if (widget.onNavigationPressed != null) {
              widget.onNavigationPressed!();
            } else {
              _handleDefaultNavigation();
            }
          },
          child: AnimatedContainer(
            duration: const Duration(milliseconds: 250),
            child: Icon(
              _getNavigationIcon(),
              color: _iconColor,
              size: 22,
            ),
          ),
        ),
      ),
    );
  }

  IconData _getNavigationIcon() {
    switch (widget.navigationType) {
      case AppBarNavigationType.back:
        return Icons.arrow_back_rounded;
      case AppBarNavigationType.close:
        return Icons.close_rounded;
      case AppBarNavigationType.home:
        return Icons.home_rounded;
    }
  }

  void _handleDefaultNavigation() {
    switch (widget.navigationType) {
      case AppBarNavigationType.back:
        Get.back();
        break;
      case AppBarNavigationType.close:
        Get.back();
        break;
      case AppBarNavigationType.home:
        Get.offAllNamed('/dashboard');
        break;
    }
  }

  Widget _buildTitle() {
    return AnimatedDefaultTextStyle(
      duration: const Duration(milliseconds: 300),
      style: TextStyle(
        color: _titleColor,
        fontSize: 22,
        fontWeight: FontWeight.w700,
        letterSpacing: -0.8,
        height: 1.2,
        shadows: [
          Shadow(
            color: _isDarkMode
                ? Colors.black.withOpacity(0.3)
                : Colors.black.withOpacity(0.05),
            offset: const Offset(0, 1),
            blurRadius: 2,
          ),
        ],
      ),
      child: Text(
        widget.title,
        maxLines: 1,
        overflow: TextOverflow.ellipsis,
      ),
    );
  }
}

/// Specialized AppBar for Category screen with custom layout
class CategoryAppBar extends StatefulWidget implements PreferredSizeWidget {
  final Widget centerContent;
  final List<Widget>? actions;
  final VoidCallback? onBackPressed;
  final Color? backgroundColor;
  final bool enableGlassmorphism;
  final bool enableGradient;

  const CategoryAppBar({
    Key? key,
    required this.centerContent,
    this.actions,
    this.onBackPressed,
    this.backgroundColor,
    this.enableGlassmorphism = true,
    this.enableGradient = true,
  }) : super(key: key);

  @override
  State<CategoryAppBar> createState() => _CategoryAppBarState();

  @override
  Size get preferredSize => const Size.fromHeight(kToolbarHeight);
}

class _CategoryAppBarState extends State<CategoryAppBar>
    with TickerProviderStateMixin {
  late AnimationController _slideController;
  late AnimationController _fadeController;
  late Animation<Offset> _slideAnimation;
  late Animation<double> _fadeAnimation;

  // Cache color values for CategoryAppBar
  bool _isFirstBuild = true;
  late Color _glassmorphicColor;
  late BoxDecoration _gradientDecoration;
  late LinearGradient _buttonGradient;

  @override
  void initState() {
    super.initState();

    // Initialize cached colors immediately
    _initializeCategoryColors();

    _slideController = AnimationController(
      duration: const Duration(milliseconds: 700),
      vsync: this,
      value: 1.0, // Start at end position to prevent flicker
    );
    _fadeController = AnimationController(
      duration: const Duration(milliseconds: 900),
      vsync: this,
      value: 1.0, // Start at full opacity to prevent flicker
    );

    _slideAnimation = Tween<Offset>(
      begin: const Offset(0, -0.3),
      end: Offset.zero,
    ).animate(CurvedAnimation(
      parent: _slideController,
      curve: Curves.easeOutBack,
    ));

    _fadeAnimation = Tween<double>(
      begin: 0.0,
      end: 1.0,
    ).animate(CurvedAnimation(
      parent: _fadeController,
      curve: Curves.easeOut,
    ));

    // Use post-frame callback to start animations smoothly
    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (mounted) {
        _slideController.reset();
        _fadeController.reset();
        _slideController.forward();
        _fadeController.forward();
      }
    });
  }

  void _initializeCategoryColors() {
    // final baseColor = widget.backgroundColor ?? const Color(0xFF667EEA);
    // _glassmorphicColor = baseColor.withOpacity(0.35);
    // MIDO backgroundColor
    final baseColor = widget.backgroundColor ?? Get.theme.primaryColor;
    _glassmorphicColor = baseColor.withOpacity(0.9);

    _gradientDecoration = BoxDecoration(
      gradient: LinearGradient(
        begin: Alignment.topLeft,
        end: Alignment.bottomRight,
        colors: [
          baseColor.withOpacity(0.95),
          const Color(0xFF764BA2).withOpacity(0.90),
          baseColor.withOpacity(0.85),
          const Color(0xFF5A67D8).withOpacity(0.92),
        ],
        stops: const [0.0, 0.3, 0.7, 1.0],
      ),
    );

    _buttonGradient = LinearGradient(
      begin: Alignment.topLeft,
      end: Alignment.bottomRight,
      colors: [
        const Color(0xFFFFFFFF).withOpacity(0.3),
        const Color(0xFFF0F8FF).withOpacity(0.2),
        const Color(0xFFFFFFFF).withOpacity(0.25),
        const Color(0xFFE6F3FF).withOpacity(0.15),
      ],
      stops: const [0.0, 0.3, 0.7, 1.0],
    );
  }

  @override
  void dispose() {
    _slideController.dispose();
    _fadeController.dispose();
    super.dispose();
  }

  @override
  void didUpdateWidget(CategoryAppBar oldWidget) {
    super.didUpdateWidget(oldWidget);
    // Re-initialize colors if backgroundColor changed
    if (oldWidget.backgroundColor != widget.backgroundColor) {
      _initializeCategoryColors();
    }
  }

  @override
  Widget build(BuildContext context) {
    // For first build, ensure colors are ready
    if (_isFirstBuild) {
      _isFirstBuild = false;
      _initializeCategoryColors();
    }

    return SlideTransition(
      position: _slideAnimation,
      child: FadeTransition(
        opacity: _fadeAnimation,
        child: Container(
          decoration: widget.enableGradient ? _gradientDecoration : null,
          child: widget.enableGlassmorphism
              ? _buildGlassmorphicCategoryBar()
              : _buildStandardCategoryBar(),
        ),
      ),
    );
  }

  Widget _buildGlassmorphicCategoryBar() {
    return ClipRRect(
      child: BackdropFilter(
        filter: ImageFilter.blur(sigmaX: 25, sigmaY: 25),
        child: Container(
          decoration: BoxDecoration(
            color: _glassmorphicColor,
            border: Border(
              bottom: BorderSide(
                color: const Color(0xFF667EEA).withOpacity(0.3),
                width: 0.5,
              ),
            ),
          ),
          child: _buildCategoryContent(),
        ),
      ),
    );
  }

  Widget _buildStandardCategoryBar() {
    return AppBar(
      backgroundColor: widget.backgroundColor ?? const Color(0xFF667EEA),
      elevation: 0,
      systemOverlayStyle: const SystemUiOverlayStyle(
        statusBarColor: Colors.transparent,
        statusBarIconBrightness: Brightness.light,
      ),
      automaticallyImplyLeading: false,
      flexibleSpace: _buildCategoryContent(),
    );
  }

  Widget _buildCategoryContent() {
    return SafeArea(
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 8),
        child: Row(
          children: [
            _buildCategoryBackButton(),
            const SizedBox(width: 8),
            Expanded(
              child: Center(child: widget.centerContent),
            ),
            // Flexible(
            //   fit: FlexFit.loose,
            //   child: Center(child: widget.centerContent),
            // ),
            const SizedBox(width: 8),
            if (widget.actions != null) ...widget.actions!,
          ],
        ),
      ),
    );
  }

  Widget _buildCategoryBackButton() {
    return Container(
      margin: const EdgeInsets.symmetric(vertical: 8),
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          borderRadius: BorderRadius.circular(16),
          onTap: () {
            HapticFeedback.mediumImpact();
            if (widget.onBackPressed != null) {
              widget.onBackPressed!();
            } else {
              Get.back();
            }
          },
          child: AnimatedContainer(
            duration: const Duration(milliseconds: 250),
            padding: const EdgeInsets.all(8),
            decoration: BoxDecoration(
              gradient: _buttonGradient,
              borderRadius: BorderRadius.circular(16),
              border: Border.all(
                color: const Color(0xFFFFFFFF).withOpacity(0.4),
                width: 1.5,
              ),
              boxShadow: [
                BoxShadow(
                  color: const Color(0xFF667EEA).withOpacity(0.3),
                  blurRadius: 12,
                  offset: const Offset(0, 4),
                  spreadRadius: 0,
                ),
                BoxShadow(
                  color: const Color(0xFFFFFFFF).withOpacity(0.4),
                  blurRadius: 8,
                  offset: const Offset(0, -2),
                  spreadRadius: 0,
                ),
              ],
            ),
            child: const Icon(
              Icons.arrow_back_rounded,
              color: Colors.white,
              size: 22,
            ),
          ),
        ),
      ),
    );
  }
}
