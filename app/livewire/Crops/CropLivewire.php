<?php

namespace App\Livewire\Crops;

use Livewire\WithFileUploads;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Crop;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class CropLivewire extends Component
{
    use WithPagination;
    use LivewireAlert;
    use WithFileUploads;

    public $search = '';
    public $paginate = 10;



    // dev by Techlink360: Properties for create modal
    public $modal = false;
    public $name;
    public $description; // New: For crop description
    public $picture; // New: For crop picture upload
    public $currentPicture; // To display existing picture
    public $crop;
    public $cropId; // New: To store the ID of the crop being edited

    protected $rules = [
        'name' => 'required|string|max:255|unique:crops,name',
        'description' => 'nullable|string|max:1000', // Added validation for description
        'picture' => 'nullable|image|max:1024', // 1MB Max
    ];

    public function render()
    {
        // dev by Techlink360: Fetch crops with search and pagination
        $crops = Crop::withCount('sensorRules', 'farmCrops')
            ->where('name', 'like', '%' . $this->search . '%')
            ->paginate($this->paginate);

        return view('livewire.crops.crop-livewire', [
            'crops' => $crops,
        ]);
    }

    // dev by Techlink360: Open create crop modal
    public function create($id = null)
    {
        $this->reset(['name', 'description', 'picture', 'currentPicture', 'crop', 'cropId']); // Reset all fields including description
        if (!empty($id)) {
            $this->cropId = $id;
            $this->crop = Crop::findOrFail($id);
            $this->name = $this->crop->name;
            $this->description = $this->crop->description; // Populate description
            $this->currentPicture = $this->crop->picture; // Load existing picture path
        }
        $this->modal = true;
    }

    // dev by Techlink360: Close create crop modal
    public function cancel()
    {
        $this->reset(['name', 'description', 'picture', 'currentPicture', 'modal', 'crop', 'cropId']);
    }

    // dev by Techlink360: Create or Update a crop
    public function store()
    {
        $rules = $this->rules;
        if ($this->crop && $this->crop->id) {
            $rules['name'] = 'required|string|max:255|unique:crops,name,' . $this->crop->id;
        }
        $this->validate($rules);

        $picturePath = $this->currentPicture; // Keep existing picture by default

        if ($this->picture) {
            // Delete old picture if updating
            if ($this->crop && $this->crop->picture) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($this->crop->picture);
            }
            $picturePath = $this->picture->store('crop_pictures', 'public');
        }

        if (empty($this->crop->id)) {
            Crop::create([
                'name' => $this->name,
                'description' => $this->description, // Save description
                'picture' => $picturePath,
            ]);
            $this->alert('success', 'Crop created successfully!');
        } else {
            $this->crop->update([
                'name' => $this->name,
                'description' => $this->description, // Update description
                'picture' => $picturePath,
            ]);
            $this->alert('success', 'Crop updated successfully!');
        }
        $this->cancel();
    }
}
