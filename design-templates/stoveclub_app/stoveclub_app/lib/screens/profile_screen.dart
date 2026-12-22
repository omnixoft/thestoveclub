import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../core/theme.dart';
import '../providers/auth_provider.dart';
import '../providers/cart_provider.dart';
import '../providers/profile_provider.dart';
import '../widgets/location_sheet.dart';
import '../services/api_service.dart';
import 'auth_screen.dart';
import 'profile_setup_screen.dart';
import 'reviews_screen.dart';
import 'saved_addresses_screen.dart';

class ProfileScreen extends StatelessWidget {
  const ProfileScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final profile = context.watch<ProfileProvider>();
    final cart = context.watch<CartProvider>();
    final auth = context.watch<AuthProvider>();

    return Scaffold(
      backgroundColor: AppTheme.background,
      appBar: AppBar(title: const Text('Profile')),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          Container(
            padding: const EdgeInsets.all(18),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(18),
            ),
            child: Row(
              children: [
                CircleAvatar(
                  radius: 28,
                  backgroundColor: AppTheme.primarySoft,
                  child: Text(
                    profile.name.isNotEmpty
                        ? profile.name[0].toUpperCase()
                        : '?',
                    style: const TextStyle(
                      fontSize: 22,
                      fontWeight: FontWeight.w800,
                      color: AppTheme.primary,
                    ),
                  ),
                ),
                const SizedBox(width: 14),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        profile.name.isEmpty ? 'Guest User' : profile.name,
                        style: const TextStyle(
                          fontWeight: FontWeight.w800,
                          fontSize: 17,
                        ),
                      ),
                      Text(
                        profile.phone.isEmpty ? 'No phone' : profile.phone,
                        style: const TextStyle(color: AppTheme.textSecondary),
                      ),
                    ],
                  ),
                ),
                IconButton(
                  onPressed: () async {
                    await Navigator.push(
                      context,
                      MaterialPageRoute(
                        builder: (_) =>
                            const ProfileSetupScreen(editable: true),
                      ),
                    );
                  },
                  icon: const Icon(
                    Icons.edit_outlined,
                    color: AppTheme.primary,
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 12),
          _tile(
            icon: auth.isLoggedIn
                ? Icons.logout_outlined
                : Icons.login_outlined,
            title: auth.isLoggedIn ? 'Logout' : 'Login / Create account',
            subtitle: auth.isLoggedIn
                ? auth.email
                : 'Optional — for order history and faster checkout',
            onTap: () async {
              if (auth.isLoggedIn) {
                await auth.logout();
              } else {
                await Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => const AuthScreen()),
                );
              }
            },
          ),
          _tile(
            icon: Icons.home_outlined,
            title: 'Saved Addresses',
            subtitle: profile.address.isEmpty ? 'Manage delivery addresses' : profile.address,
            onTap: () => Navigator.push(
              context,
              MaterialPageRoute(
                builder: (_) => const SavedAddressesScreen(),
              ),
            ),
          ),
          _tile(
            icon: Icons.star_outline,
            title: 'Reviews & Ratings',
            subtitle: 'View customer reviews or rate a delivered order',
            onTap: () => Navigator.push(
              context,
              MaterialPageRoute(
                builder: (_) => const ReviewsScreen(),
              ),
            ),
          ),
          _tile(
            icon: Icons.location_on_outlined,
            title: 'Delivery Area',
            subtitle: cart.locationLabel,
            onTap: () async {
              try {
                final home = await ApiService().getHome();
                if (!context.mounted) return;
                await showLocationPicker(
                  context: context,
                  cities: home.cities,
                  branches: home.branches,
                  logoUrl: home.restaurant.logo,
                );
              } catch (_) {}
            },
          ),
        ],
      ),
    );
  }

  Widget _tile({
    required IconData icon,
    required String title,
    required String subtitle,
    required VoidCallback onTap,
  }) {
    return Container(
      margin: const EdgeInsets.only(bottom: 10),
      child: ListTile(
        onTap: onTap,
        tileColor: Colors.white,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        leading: Icon(icon, color: AppTheme.primary),
        title: Text(title, style: const TextStyle(fontWeight: FontWeight.w700)),
        subtitle: Text(subtitle, maxLines: 2, overflow: TextOverflow.ellipsis),
        trailing: const Icon(Icons.chevron_right),
      ),
    );
  }
}
