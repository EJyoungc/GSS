<div>
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">{{ $isEdit ? 'Edit Farm' : 'Create New Farm' }}</h3>
        </div>
        <!-- /.card-header -->
        <!-- form start -->
        <form wire:submit.prevent="save">
            <div class="card-body">
                <div class="form-group">
                    <label for="name">Farm Name</label>
                    <input type="text" class="form-control" id="name" wire:model="name" placeholder="Enter farm name">
                    @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea class="form-control" id="description" rows="3" wire:model="description"
                        placeholder="Enter description"></textarea>
                    @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="crop_id">Crop</label>
                    <select class="form-control" id="crop_id" wire:model="crop_id">
                        <option value="">Select Crop</option>
                        @foreach ($crops as $crop)
                            <option value="{{ $crop->id }}">{{ $crop->name }}</option>
                        @endforeach
                    </select>
                    @error('crop_id') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="team_id">Team</label>
                    <select class="form-control" id="team_id" wire:model="team_id">
                        <option value="">Select Team</option>
                        @foreach ($teams as $team)
                            <option value="{{ $team->id }}">{{ $team->name }}</option>
                        @endforeach
                    </select>
                    @error('team_id') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Location (Drag marker or click on map)</label>
                    <p>Latitude: <span x-text="$wire.latitude"></span>, Longitude: <span
                            x-text="$wire.longitude"></span></p>
                    <div id="mapid" style="height: 300px; width: 100%;" wire:ignore></div>
                    <input type="hidden" wire:model="longitude">
                    <input type="hidden" wire:model="latitude">
                    @error('longitude') <span class="text-danger">{{ $message }}</span> @enderror
                    @error('latitude') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>
            <!-- /.card-body -->

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Update Farm' : 'Create Farm' }} <x-spinner
                        for="save" /></button>
            </div>
        </form>
    </div>
    <!-- /.card -->

    @push('scripts')
        <script>
            document.addEventListener('livewire:initialized', () => {
                let map = null;
                let marker = null;

                const initializeMap = () => {
                    if (map) map.remove(); // Remove existing map if any

                    map = L.map('mapid').setView([-15.786111, 35.005833], 13);

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                    }).addTo(map);

                    marker = L.marker([-15.786111, 35.005833], { draggable: true }).addTo(map);

                    marker.on('dragend', function (e) {
                        let latlng = marker.getLatLng();
                        @this.set('latitude', latlng.lat);
                        @this.set('longitude', latlng.lng);
                    });

                    map.on('click', function (e) {
                        marker.setLatLng(e.latlng);
                        @this.set('latitude', e.latlng.lat);
                        @this.set('longitude', e.latlng.lng);
                    });

                    // dev by Techlink360: Invalidate map size after initialization to fix rendering issues
                    map.invalidateSize();
                };

                // Initialize map when component is loaded
                initializeMap();

                // Update map center if Livewire properties change (e.g., initial load)
                Livewire.on('set-map-coordinates', (coords) => {
                    if (map && marker) {
                        map.setView([coords.latitude, coords.longitude], map.getZoom());
                        marker.setLatLng([coords.latitude, coords.longitude]);
                    }
                });
            });
        </script>
    @endpush
</div>