import 'package:flutter/material.dart';
import 'package:geolocator/geolocator.dart';
import 'package:provider/provider.dart';
import '../core/theme.dart';
import '../models/models.dart';
import '../providers/cart_provider.dart';
import '../services/api_service.dart';

Future<bool> showLocationPicker({
  required BuildContext context,
  required List<City> cities,
  required List<Branch> branches,
  String? logoUrl,
  bool dismissible = true,
}) async {
  final result = await showModalBottomSheet<bool>(
    context: context,
    isScrollControlled: true,
    isDismissible: dismissible,
    enableDrag: dismissible,
    backgroundColor: Colors.transparent,
    builder: (_) => LocationSheet(
      cities: cities,
      branches: branches,
      logoUrl: logoUrl,
    ),
  );
  return result == true;
}

class LocationSheet extends StatefulWidget {
  const LocationSheet({
    super.key,
    required this.cities,
    required this.branches,
    this.logoUrl,
  });

  final List<City> cities;
  final List<Branch> branches;
  final String? logoUrl;

  @override
  State<LocationSheet> createState() => _LocationSheetState();
}

class _LocationSheetState extends State<LocationSheet> {
  final _api = ApiService();
  final _areaSearch = TextEditingController();
  late OrderType _type;
  City? _city;
  DeliveryArea? _area;
  Branch? _branch;
  List<DeliveryArea> _areas = [];
  bool _loadingAreas = false;
  bool _detectingGps = false;
  String? _gpsMessage;

  @override
  void initState() {
    super.initState();
    final cart = context.read<CartProvider>();
    _type = cart.orderType;
    _city = cart.selectedCity;
    _area = cart.selectedArea;
    _branch = cart.selectedBranch;
    if (_city != null) {
      _loadAreas(_city!.id, keepSelected: true);
    } else {
      Future.microtask(_detectGps);
    }
  }

  Future<void> _loadAreas(int cityId, {bool keepSelected = false}) async {
    setState(() {
      _loadingAreas = true;
      _areas = [];
      if (!keepSelected) _area = null;
    });
    try {
      final areas = await _api.getAreas(cityId);
      if (mounted) {
        setState(() {
          _areas = areas;
          _loadingAreas = false;
          if (keepSelected && _area != null) {
            _area = areas.where((a) => a.id == _area!.id).firstOrNull ?? _area;
          }
        });
      }
    } catch (_) {
      if (mounted) setState(() => _loadingAreas = false);
    }
  }

  Future<void> _detectGps() async {
    if (_type != OrderType.delivery) return;
    setState(() {
      _detectingGps = true;
      _gpsMessage = 'Detecting nearest area...';
    });

    try {
      var permission = await Geolocator.checkPermission();
      if (permission == LocationPermission.denied) {
        permission = await Geolocator.requestPermission();
      }
      if (permission == LocationPermission.denied ||
          permission == LocationPermission.deniedForever) {
        setState(() {
          _detectingGps = false;
          _gpsMessage = 'Location permission denied. Select manually.';
        });
        return;
      }

      final pos = await Geolocator.getCurrentPosition(
        locationSettings: const LocationSettings(accuracy: LocationAccuracy.medium),
      );
      final coords = await _api.getAreasCoords();
      AreaCoord? nearest;
      var minDistance = double.infinity;

      for (final area in coords) {
        final d = ApiService.distanceKm(
          pos.latitude,
          pos.longitude,
          area.latitude,
          area.longitude,
        );
        if (d < minDistance) {
          minDistance = d;
          nearest = area;
        }
      }

      if (nearest != null && minDistance < 10) {
        final city = widget.cities.where((c) => c.id == nearest!.cityId).firstOrNull;
        if (city != null) {
          setState(() {
            _city = city;
            _gpsMessage =
                'Matched: ${nearest!.name} (${minDistance.toStringAsFixed(1)} km)';
          });
          await _loadAreas(city.id);
          final matched = _areas.where((a) => a.id == nearest!.id).firstOrNull;
          if (matched != null && mounted) {
            setState(() => _area = matched);
          }
        }
      } else {
        setState(() => _gpsMessage = 'Please select area manually');
      }
    } catch (_) {
      setState(() => _gpsMessage = 'GPS failed. Select manually.');
    } finally {
      if (mounted) setState(() => _detectingGps = false);
    }
  }

  List<DeliveryArea> get _filteredAreas {
    final q = _areaSearch.text.trim().toLowerCase();
    if (q.isEmpty) return _areas;
    return _areas.where((a) => a.name.toLowerCase().contains(q)).toList();
  }

  bool get _canConfirm =>
      _type == OrderType.delivery ? _area != null : _branch != null;

  void _confirm() {
    final cart = context.read<CartProvider>();
    cart.setOrderType(_type);
    if (_type == OrderType.delivery) {
      cart.setCity(_city);
      cart.setArea(_area);
      cart.setBranch(null);
    } else {
      cart.setBranch(_branch);
      cart.setCity(null);
      cart.setArea(null);
    }
    cart.saveLocation();
    Navigator.pop(context, true);
  }

  @override
  Widget build(BuildContext context) {
    final height = MediaQuery.of(context).size.height * 0.9;
    return Container(
      height: height,
      decoration: const BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.vertical(top: Radius.circular(24)),
      ),
      child: SafeArea(
        child: Padding(
          padding: const EdgeInsets.fromLTRB(20, 8, 20, 16),
          child: Column(
            children: [
              Container(
                width: 40,
                height: 4,
                margin: const EdgeInsets.only(bottom: 16),
                decoration: BoxDecoration(
                  color: Colors.grey.shade300,
                  borderRadius: BorderRadius.circular(2),
                ),
              ),
              if (widget.logoUrl != null)
                ClipRRect(
                  borderRadius: BorderRadius.circular(40),
                  child: Image.network(
                    widget.logoUrl!,
                    width: 64,
                    height: 64,
                    fit: BoxFit.cover,
                    errorBuilder: (_, __, ___) => const Icon(Icons.restaurant, size: 40),
                  ),
                ),
              const SizedBox(height: 10),
              const Text(
                'Select your order type',
                style: TextStyle(fontWeight: FontWeight.w800, fontSize: 16),
              ),
              const SizedBox(height: 12),
              Row(
                children: [
                  _typeBtn('DELIVERY', OrderType.delivery, Icons.delivery_dining),
                  const SizedBox(width: 10),
                  _typeBtn('PICK-UP', OrderType.pickup, Icons.storefront),
                ],
              ),
              if (_type == OrderType.delivery) ...[
                const SizedBox(height: 10),
                Row(
                  children: [
                    Expanded(
                      child: Text(
                        _gpsMessage ?? 'Use GPS to auto-match your area',
                        style: const TextStyle(fontSize: 12, color: AppTheme.textSecondary),
                      ),
                    ),
                    TextButton.icon(
                      onPressed: _detectingGps ? null : _detectGps,
                      icon: _detectingGps
                          ? const SizedBox(
                              width: 14,
                              height: 14,
                              child: CircularProgressIndicator(strokeWidth: 2),
                            )
                          : const Icon(Icons.my_location, size: 16),
                      label: const Text('GPS'),
                    ),
                  ],
                ),
              ],
              const SizedBox(height: 8),
              Expanded(
                child: _type == OrderType.delivery ? _deliveryBody() : _pickupBody(),
              ),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton(
                  onPressed: _canConfirm ? _confirm : null,
                  child: const Text('Confirm Location'),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _typeBtn(String label, OrderType type, IconData icon) {
    final selected = _type == type;
    return Expanded(
      child: GestureDetector(
        onTap: () => setState(() => _type = type),
        child: AnimatedContainer(
          duration: const Duration(milliseconds: 180),
          padding: const EdgeInsets.symmetric(vertical: 12),
          decoration: BoxDecoration(
            color: selected
                ? (type == OrderType.delivery ? AppTheme.yellow : AppTheme.primary)
                : Colors.white,
            borderRadius: BorderRadius.circular(28),
            border: Border.all(
              color: selected
                  ? (type == OrderType.delivery ? AppTheme.yellow : AppTheme.primary)
                  : AppTheme.border,
            ),
          ),
          child: Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Icon(icon, size: 18, color: selected ? AppTheme.textPrimary : AppTheme.primary),
              const SizedBox(width: 6),
              Flexible(
                child: Text(
                  label,
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: TextStyle(
                    fontWeight: FontWeight.w800,
                    color: selected ? AppTheme.textPrimary : AppTheme.primary,
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _deliveryBody() {
    return Column(
      children: [
        DropdownButtonFormField<City>(
          value: _city,
          isExpanded: true,
          decoration: const InputDecoration(labelText: 'Select City'),
          items: widget.cities
              .map((c) => DropdownMenuItem(value: c, child: Text(c.name, overflow: TextOverflow.ellipsis)))
              .toList(),
          onChanged: (city) {
            setState(() {
              _city = city;
              _areaSearch.clear();
            });
            if (city != null) _loadAreas(city.id);
          },
        ),
        const SizedBox(height: 12),
        TextField(
          controller: _areaSearch,
          onChanged: (_) => setState(() {}),
          enabled: _city != null && !_loadingAreas,
          decoration: const InputDecoration(
            labelText: 'Search your area...',
            prefixIcon: Icon(Icons.search),
          ),
        ),
        const SizedBox(height: 8),
        Expanded(
          child: _loadingAreas
              ? const Center(child: CircularProgressIndicator(color: AppTheme.primary))
              : _city == null
                  ? const Center(child: Text('Please select a city first', style: TextStyle(color: AppTheme.textSecondary)))
                  : _filteredAreas.isEmpty
                      ? const Center(child: Text('No area found', style: TextStyle(color: AppTheme.textSecondary)))
                      : ListView.builder(
                          itemCount: _filteredAreas.length,
                          itemBuilder: (_, i) {
                            final area = _filteredAreas[i];
                            final selected = _area?.id == area.id;
                            return ListTile(
                              dense: true,
                              selected: selected,
                              selectedTileColor: AppTheme.primary.withValues(alpha: 0.08),
                              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                              leading: Icon(
                                selected ? Icons.radio_button_checked : Icons.radio_button_off,
                                color: selected ? AppTheme.primary : AppTheme.textSecondary,
                              ),
                              title: Text(area.name, maxLines: 1, overflow: TextOverflow.ellipsis),
                              subtitle: Text(
                                'Rs. ${area.deliveryFee.toStringAsFixed(0)} • ${area.deliveryTime}',
                                style: const TextStyle(fontSize: 12),
                              ),
                              onTap: () => setState(() => _area = area),
                            );
                          },
                        ),
        ),
      ],
    );
  }

  Widget _pickupBody() {
    return ListView.builder(
      itemCount: widget.branches.length,
      itemBuilder: (_, i) {
        final branch = widget.branches[i];
        final selected = _branch?.id == branch.id;
        return ListTile(
          selected: selected,
          selectedTileColor: AppTheme.primary.withValues(alpha: 0.08),
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
          leading: Icon(
            selected ? Icons.storefront : Icons.storefront_outlined,
            color: selected ? AppTheme.primary : AppTheme.textSecondary,
          ),
          title: Text(branch.name, maxLines: 1, overflow: TextOverflow.ellipsis),
          subtitle: Text(branch.location, maxLines: 1, overflow: TextOverflow.ellipsis),
          onTap: () => setState(() => _branch = branch),
        );
      },
    );
  }

  @override
  void dispose() {
    _areaSearch.dispose();
    super.dispose();
  }
}
