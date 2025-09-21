<!-- Modern Livewire Modal for Barang Management -->
<div class="font-inter">
    <!-- Add New Item Modal -->
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4" 
         x-data="{ show: false }" 
         x-show="show" 
         x-cloak
         @open-add-modal.window="show = true"
         @close-modal.window="show = false">
        
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity" 
             x-show="show" 
             x-transition:enter="ease-out duration-300" 
             x-transition:enter-start="opacity-0" 
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200" 
             x-transition:leave-start="opacity-100" 
             x-transition:leave-end="opacity-0"
             @click="show = false"></div>

        <!-- Modal Content -->
        <div class="relative w-full max-w-2xl mx-4 bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden" 
             x-show="show"
             x-transition:enter="ease-out duration-300" 
             x-transition:enter-start="opacity-0 transform scale-95" 
             x-transition:enter-end="opacity-100 transform scale-100"
             x-transition:leave="ease-in duration-200" 
             x-transition:leave-start="opacity-100 transform scale-100" 
             x-transition:leave-end="opacity-0 transform scale-95">
            
            <!-- Header -->
            <div class="bg-slate-800 px-6 py-4 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white flex items-center">
                    <i data-lucide="plus-circle" class="h-5 w-5 mr-2"></i>
                    Tambah Data Barang
                </h3>
                <button type="button" 
                        class="text-slate-300 hover:text-white transition-colors p-1 rounded-lg hover:bg-slate-700"
                        wire:click="closeModal"
                        @click="show = false">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <!-- Form Content -->
            <form wire:submit.prevent="saveData" class="p-6 space-y-6">
                
                <!-- Nama Barang -->
                <div class="space-y-2">
                    <label for="nama" class="block text-sm font-medium text-slate-800">
                        Nama Barang <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="package" class="h-5 w-5 text-slate-400"></i>
                        </div>
                        <input type="text" 
                               id="nama"
                               wire:model.live="nama"
                               class="block w-full pl-11 pr-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-transparent transition-all duration-200 @error('nama') border-red-400 focus:ring-red-500 @enderror"
                               placeholder="Masukkan nama barang">
                    </div>
                    @error('nama')
                    <p class="text-sm text-red-500 flex items-center">
                        <i data-lucide="alert-circle" class="h-4 w-4 mr-1.5"></i>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Harga Awal -->
                <div class="space-y-2">
                    <label for="harga" class="block text-sm font-medium text-slate-800">
                        Harga Awal <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="dollar-sign" class="h-5 w-5 text-slate-400"></i>
                        </div>
                        <input type="number" 
                               id="harga"
                               wire:model.live="harga"
                               class="block w-full pl-11 pr-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-transparent transition-all duration-200 @error('harga') border-red-400 focus:ring-red-500 @enderror"
                               placeholder="Masukkan harga awal"
                               min="0"
                               step="1000">
                    </div>
                    @error('harga')
                    <p class="text-sm text-red-500 flex items-center">
                        <i data-lucide="alert-circle" class="h-4 w-4 mr-1.5"></i>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Deskripsi -->
                <div class="space-y-2">
                    <label for="deskripsi" class="block text-sm font-medium text-slate-800">
                        Deskripsi Barang <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute top-3 left-0 pl-3 flex items-start pointer-events-none">
                            <i data-lucide="file-text" class="h-5 w-5 text-slate-400"></i>
                        </div>
                        <textarea id="deskripsi"
                                  wire:model.live="deskripsi"
                                  rows="3"
                                  class="block w-full pl-11 pr-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-transparent transition-all duration-200 resize-none @error('deskripsi') border-red-400 focus:ring-red-500 @enderror"
                                  placeholder="Deskripsikan barang dengan detail"></textarea>
                    </div>
                    @error('deskripsi')
                    <p class="text-sm text-red-500 flex items-center">
                        <i data-lucide="alert-circle" class="h-4 w-4 mr-1.5"></i>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Upload Gambar -->
                <div class="space-y-2">
                    <label for="gambar" class="block text-sm font-medium text-slate-800">
                        Gambar Barang <span class="text-red-500">*</span>
                        <span class="text-xs text-slate-500">(Maksimal 4 gambar)</span>
                    </label>
                    
                    <!-- File Input Area -->
                    <div class="relative">
                        <input type="file" 
                               id="gambar"
                               wire:model="gambar"
                               multiple
                               accept="image/png,image/jpg,image/jpeg"
                               class="hidden">
                        
                        <div class="border-2 border-dashed border-slate-300 rounded-xl p-6 text-center hover:border-slate-400 transition-colors cursor-pointer"
                             onclick="document.getElementById('gambar').click()">
                            <div class="flex flex-col items-center space-y-3">
                                <div class="p-3 bg-slate-100 rounded-full">
                                    <i data-lucide="image-plus" class="h-8 w-8 text-slate-600"></i>
                                </div>
                                <div>
                                    <p class="text-slate-800 font-medium">Klik untuk upload gambar</p>
                                    <p class="text-sm text-slate-500">PNG, JPG, JPEG (Max. 4 files)</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    @error('gambar.*')
                    <p class="text-sm text-red-500 flex items-center">
                        <i data-lucide="alert-circle" class="h-4 w-4 mr-1.5"></i>
                        {{ $message }}
                    </p>
                    @enderror
                    @error('gambar')
                    <p class="text-sm text-red-500 flex items-center">
                        <i data-lucide="alert-circle" class="h-4 w-4 mr-1.5"></i>
                        {{ $message }}
                    </p>
                    @enderror

                    <!-- Loading Indicator -->
                    <div wire:loading wire:target="gambar" class="flex items-center justify-center py-4">
                        <div class="flex items-center space-x-2 text-slate-600">
                            <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-slate-800"></div>
                            <span class="text-sm">Mengupload gambar...</span>
                        </div>
                    </div>

                    <!-- Preview Images -->
                    @if ($gambar && count($gambar) > 0)
                    <div class="grid grid-cols-2 gap-4 mt-4">
                        @foreach ($gambar as $index => $image)
                        <div class="relative group">
                            <img src="{{ $image->temporaryUrl() }}" 
                                 alt="Preview {{ $index + 1 }}"
                                 class="w-full h-32 object-cover rounded-lg border border-slate-200">
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all duration-200 rounded-lg flex items-center justify-center">
                                <button type="button" 
                                        class="opacity-0 group-hover:opacity-100 bg-red-500 text-white p-2 rounded-full transition-all duration-200 hover:bg-red-600"
                                        wire:click="removeImage({{ $index }})">
                                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end space-x-3 pt-6 border-t border-slate-200">
                    <button type="button" 
                            class="px-6 py-2.5 text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl font-medium transition-colors"
                            wire:click="closeModal"
                            @click="show = false">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-6 py-2.5 bg-black text-white rounded-xl font-medium hover:bg-slate-900 transition-colors flex items-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed"
                            wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="saveData">
                            <i data-lucide="save" class="h-4 w-4 mr-2"></i>
                            Simpan Data
                        </span>
                        <span wire:loading wire:target="saveData" class="flex items-center">
                            <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></div>
                            Menyimpan...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Item Modal -->
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4" 
         x-data="{ show: false }" 
         x-show="show" 
         x-cloak
         @open-edit-modal.window="show = true"
         @close-modal.window="show = false">
        
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity" 
             x-show="show" 
             x-transition:enter="ease-out duration-300" 
             x-transition:enter-start="opacity-0" 
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200" 
             x-transition:leave-start="opacity-100" 
             x-transition:leave-end="opacity-0"
             @click="show = false"></div>

        <!-- Modal Content -->
        <div class="relative w-full max-w-2xl mx-4 bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden" 
             x-show="show"
             x-transition:enter="ease-out duration-300" 
             x-transition:enter-start="opacity-0 transform scale-95" 
             x-transition:enter-end="opacity-100 transform scale-100"
             x-transition:leave="ease-in duration-200" 
             x-transition:leave-start="opacity-100 transform scale-100" 
             x-transition:leave-end="opacity-0 transform scale-95">
            
            <!-- Header -->
            <div class="bg-slate-800 px-6 py-4 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white flex items-center">
                    <i data-lucide="edit" class="h-5 w-5 mr-2"></i>
                    Update Data Barang
                </h3>
                <button type="button" 
                        class="text-slate-300 hover:text-white transition-colors p-1 rounded-lg hover:bg-slate-700"
                        wire:click="closeModal"
                        @click="show = false">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <!-- Form Content (Same structure as Add Modal but with updateData method) -->
            <form wire:submit.prevent="updateData" class="p-6 space-y-6">
                
                <!-- Same form fields as above but for editing -->
                <!-- Nama Barang -->
                <div class="space-y-2">
                    <label for="nama_edit" class="block text-sm font-medium text-slate-800">
                        Nama Barang <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="package" class="h-5 w-5 text-slate-400"></i>
                        </div>
                        <input type="text" 
                               id="nama_edit"
                               wire:model.defer="nama"
                               class="block w-full pl-11 pr-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-transparent transition-all duration-200 @error('nama') border-red-400 focus:ring-red-500 @enderror"
                               placeholder="Masukkan nama barang">
                    </div>
                    @error('nama')
                    <p class="text-sm text-red-500 flex items-center">
                        <i data-lucide="alert-circle" class="h-4 w-4 mr-1.5"></i>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Harga Awal -->
                <div class="space-y-2">
                    <label for="harga_edit" class="block text-sm font-medium text-slate-800">
                        Harga Awal <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="dollar-sign" class="h-5 w-5 text-slate-400"></i>
                        </div>
                        <input type="number" 
                               id="harga_edit"
                               wire:model.defer="harga"
                               class="block w-full pl-11 pr-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-transparent transition-all duration-200 @error('harga') border-red-400 focus:ring-red-500 @enderror"
                               placeholder="Masukkan harga awal"
                               min="0"
                               step="1000">
                    </div>
                    @error('harga')
                    <p class="text-sm text-red-500 flex items-center">
                        <i data-lucide="alert-circle" class="h-4 w-4 mr-1.5"></i>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Deskripsi -->
                <div class="space-y-2">
                    <label for="deskripsi_edit" class="block text-sm font-medium text-slate-800">
                        Deskripsi Barang <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute top-3 left-0 pl-3 flex items-start pointer-events-none">
                            <i data-lucide="file-text" class="h-5 w-5 text-slate-400"></i>
                        </div>
                        <textarea id="deskripsi_edit"
                                  wire:model.defer="deskripsi"
                                  rows="3"
                                  class="block w-full pl-11 pr-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-transparent transition-all duration-200 resize-none @error('deskripsi') border-red-400 focus:ring-red-500 @enderror"
                                  placeholder="Deskripsikan barang dengan detail"></textarea>
                    </div>
                    @error('deskripsi')
                    <p class="text-sm text-red-500 flex items-center">
                        <i data-lucide="alert-circle" class="h-4 w-4 mr-1.5"></i>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Existing Images -->
                @if(count($uploaded_gambar) > 0)
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-800">Gambar Saat Ini</label>
                    <div class="grid grid-cols-2 gap-4">
                        @foreach ($uploaded_gambar as $image)
                        <div class="relative group">
                            <img src="{{ asset('storage/' . $image->image) }}" 
                                 alt="Current image"
                                 class="w-full h-32 object-cover rounded-lg border border-slate-200 {{ in_array($image->id_gambar, $delImageid) ? 'opacity-50 grayscale' : '' }}">
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all duration-200 rounded-lg flex items-center justify-center">
                                <button type="button" 
                                        class="opacity-0 group-hover:opacity-100 {{ in_array($image->id_gambar, $delImageid) ? 'bg-green-500 hover:bg-green-600' : 'bg-red-500 hover:bg-red-600' }} text-white p-2 rounded-full transition-all duration-200"
                                        wire:click="{{ in_array($image->id_gambar, $delImageid) ? 'restoreImage' : 'delImage' }}({{ $image->id_gambar }})">
                                    @if(in_array($image->id_gambar, $delImageid))
                                        <i data-lucide="undo" class="h-4 w-4"></i>
                                    @else
                                        <i data-lucide="trash-2" class="h-4 w-4"></i>
                                    @endif
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Upload New Images -->
                <div class="space-y-2">
                    <label for="gambar_edit" class="block text-sm font-medium text-slate-800">
                        Upload Gambar Baru
                        <span class="text-xs text-slate-500">(Opsional)</span>
                    </label>
                    
                    <!-- File Input Area -->
                    <div class="relative">
                        <input type="file" 
                               id="gambar_edit"
                               wire:model.defer="gambar"
                               multiple
                               accept="image/png,image/jpg,image/jpeg"
                               class="hidden">
                        
                        <div class="border-2 border-dashed border-slate-300 rounded-xl p-6 text-center hover:border-slate-400 transition-colors cursor-pointer"
                             onclick="document.getElementById('gambar_edit').click()">
                            <div class="flex flex-col items-center space-y-3">
                                <div class="p-3 bg-slate-100 rounded-full">
                                    <i data-lucide="image-plus" class="h-8 w-8 text-slate-600"></i>
                                </div>
                                <div>
                                    <p class="text-slate-800 font-medium">Klik untuk upload gambar baru</p>
                                    <p class="text-sm text-slate-500">PNG, JPG, JPEG</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Preview New Images -->
                    @if ($gambar && count($gambar) > 0)
                    <div class="grid grid-cols-2 gap-4 mt-4">
                        @foreach ($gambar as $index => $image)
                        <div class="relative group">
                            <img src="{{ $image->temporaryUrl() }}" 
                                 alt="New Preview {{ $index + 1 }}"
                                 class="w-full h-32 object-cover rounded-lg border border-slate-200">
                            <div class="absolute top-2 right-2">
                                <span class="bg-green-500 text-white px-2 py-1 text-xs rounded-full">Baru</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end space-x-3 pt-6 border-t border-slate-200">
                    <button type="button" 
                            class="px-6 py-2.5 text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl font-medium transition-colors"
                            wire:click="closeModal"
                            @click="show = false">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-6 py-2.5 bg-black text-white rounded-xl font-medium hover:bg-slate-900 transition-colors flex items-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed"
                            wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="updateData">
                            <i data-lucide="save" class="h-4 w-4 mr-2"></i>
                            Update Data
                        </span>
                        <span wire:loading wire:target="updateData" class="flex items-center">
                            <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></div>
                            Mengupdate...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Required Scripts -->
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>

<style>
    [x-cloak] { display: none !important; }
    .font-inter { font-family: 'Inter', sans-serif; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        lucide.createIcons();
    });

    // Re-initialize icons after Livewire updates
    document.addEventListener('livewire:update', function() {
        lucide.createIcons();
    });
</script>