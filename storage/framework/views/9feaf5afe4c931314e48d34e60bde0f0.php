<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'name' => 'image',
    'label' => 'Product Image',
    'existing' => null,   // current stored image path (edit mode)
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'name' => 'image',
    'label' => 'Product Image',
    'existing' => null,   // current stored image path (edit mode)
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div x-data="cameraInput({
    existingUrl: <?php echo e($existing ? "'".asset('storage/'.$existing)."'" : 'null'); ?>

})"
    class="relative">

    <label class="block text-sm font-bold text-gray-700 mb-1.5"><?php echo e($label); ?></label>

    
    <div x-show="previewUrl" x-cloak class="mt-1 mb-2 flex items-center gap-3">
        <img :src="previewUrl" class="h-20 w-20 rounded-xl object-cover ring-1 ring-gray-200" alt="Image preview"/>
        <span class="text-xs text-gray-400" x-text="previewLabel"></span>
    </div>
    <div x-show="!previewUrl && !hasExisting" class="mt-1 mb-2 h-20 w-20 rounded-xl bg-gray-100 border-2 border-dashed border-gray-200 flex items-center justify-center">
        <svg class="h-8 w-8 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0 0 21.75 19.5V4.5A1.5 1.5 0 0 0 20.25 3H3.75A1.5 1.5 0 0 0 2.25 4.5v15A1.5 1.5 0 0 0 3.75 21Z"/></svg>
    </div>

    
    <div class="flex flex-wrap gap-2">
        <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs font-bold text-gray-700 hover:bg-gray-50 transition-colors shadow-sm">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M18 15.75h1.5A2.25 2.25 0 0021.75 13.5V6.75A2.25 2.25 0 0019.5 4.5h-15A2.25 2.25 0 002.25 6.75v6.75A2.25 2.25 0 004.5 15.75H6m.75-11.25v7.5m6-7.5v7.5"/></svg>
            Upload File
            <input type="file" accept="image/jpeg,image/png,image/webp"
                name="<?php echo e($name); ?>"
                class="hidden"
                x-ref="fileInput"
                @change="onFileChosen($event)"/>
        </label>

        <button type="button" @click="openCamera()"
            class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 px-4 py-2 text-xs font-bold text-white hover:bg-blue-500 transition-colors shadow-sm">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.75.07-1.124.184C3.302 7.672 3 8.273 3 9.25v.75c0 .414.336.75.75.75h16.5a.75.75 0 00.75-.75V9.25c0-.977-.302-1.578-1.062-1.836a5.072 5.072 0 00-1.124-.184 2.31 2.31 0 01-1.64-1.055l-.822-1.316A2.25 2.25 0 0014.08 4.5h-4.16a2.25 2.25 0 00-1.972 1.159l-.821 1.316zM12 7.5a3.75 3.75 0 000 7.5 3.75 3.75 0 000-7.5z"/></svg>
            Take Photo
        </button>
    </div>

    
    <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1.5 text-xs font-medium text-red-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    
    <div x-show="false" x-init="hasExisting = <?php echo e($existing ? 'true' : 'false'); ?>; if (hasExisting) previewLabel = 'Current image — taking a photo or uploading replaces it'"></div>

    
    <div x-show="open" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        style="background: rgba(15, 23, 42, 0.75); backdrop-filter: blur(2px);"
        @keydown.escape.window="closeCamera()"
        @click.self="closeCamera()">

        <div class="w-full max-w-lg rounded-2xl bg-white shadow-2xl overflow-hidden"
            @click.stop>

            
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 bg-gray-50">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.75.07-1.124.184C3.302 7.672 3 8.273 3 9.25v.75c0 .414.336.75.75.75h16.5a.75.75 0 00.75-.75V9.25c0-.977-.302-1.578-1.062-1.836a5.072 5.072 0 00-1.124-.184 2.31 2.31 0 01-1.64-1.055l-.822-1.316A2.25 2.25 0 0014.08 4.5h-4.16a2.25 2.25 0 00-1.972 1.159l-.821 1.316zM12 7.5a3.75 3.75 0 000 7.5 3.75 3.75 0 000-7.5z"/></svg>
                    <h3 class="font-bold text-gray-900">Camera Capture</h3>
                </div>
                <button type="button" @click="closeCamera()"
                    class="rounded-lg p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>

            
            <div class="relative bg-black aspect-[4/3] flex items-center justify-center">
                
                <video x-ref="video" x-show="!capturedUrl" autoplay playsinline muted
                    class="h-full w-full object-cover"></video>

                
                <img x-show="capturedUrl" :src="capturedUrl" x-cloak
                    class="h-full w-full object-contain bg-black"/>

                
                <div x-show="!streaming && !capturedUrl && !error" class="absolute inset-0 flex flex-col items-center justify-center text-gray-400">
                    <svg class="h-10 w-10 animate-pulse" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                    <p class="mt-2 text-sm">Starting camera&hellip;</p>
                </div>

                
                <div x-show="error" class="absolute inset-0 flex flex-col items-center justify-center px-6 text-center">
                    <svg class="h-10 w-10 text-red-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                    <p class="mt-2 text-sm font-semibold text-red-300" x-text="error"></p>
                    <p class="mt-1 text-xs text-gray-400">Make sure the browser has camera permission, or use "Upload File" instead.</p>
                </div>

                
                <button type="button" x-show="streaming && !capturedUrl" @click="switchCamera()"
                    class="absolute top-3 right-3 rounded-xl bg-black/50 backdrop-blur px-3 py-2 text-white text-xs font-bold hover:bg-black/70 transition-colors">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992V4.356m0 4.992-3.181-3.183a8.25 8.25 0 0 0-13.803 3.7M4.031 9.865a8.25 8.25 0 0 0 13.803 3.7l3.181-3.182m0 4.991v-4.99"/></svg>
                </button>
            </div>

            
            <div class="px-5 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-between gap-3">

                <template x-if="!capturedUrl">
                    <div class="flex items-center gap-3 w-full justify-center">
                        <button type="button" @click="capture()"
                            :disabled="!streaming"
                            class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-blue-500 disabled:opacity-40 disabled:cursor-not-allowed transition-colors">
                            <span class="flex h-4 w-4 items-center justify-center">
                                <span class="h-3.5 w-3.5 rounded-full border-2 border-white"></span>
                            </span>
                            Capture
                        </button>
                    </div>
                </template>

                <template x-if="capturedUrl">
                    <div class="flex items-center justify-end gap-2 w-full">
                        <button type="button" @click="retake()"
                            class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-600 hover:bg-gray-50 transition-colors">
                            Retake
                        </button>
                        <button type="button" @click="usePhoto()"
                            class="inline-flex items-center gap-2 rounded-xl bg-green-600 px-5 py-2 text-sm font-bold text-white shadow-sm hover:bg-green-500 transition-colors">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            Use Photo
                        </button>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>

<script>
    function cameraInput({ existingUrl = null }) {
        return {
            open: false,
            streaming: false,
            error: '',
            capturedUrl: null,
            previewUrl: existingUrl,
            previewLabel: existingUrl ? 'Current image — a new photo or upload will replace it' : '',
            hasExisting: false,
            facingMode: 'environment',
            stream: null,

            async openCamera() {
                this.open = true;
                this.error = '';
                this.capturedUrl = null;
                await this.$nextTick();
                await this.startStream();
            },

            async startStream() {
                try {
                    this.stopStream();
                    this.stream = await navigator.mediaDevices.getUserMedia({
                        video: { facingMode: this.facingMode, width: { ideal: 1920 }, height: { ideal: 1440 } },
                        audio: false,
                    });
                    this.$refs.video.srcObject = this.stream;
                    await this.$refs.video.play().catch(() => {});
                    this.streaming = true;
                } catch (e) {
                    this.streaming = false;
                    this.error = e.name === 'NotAllowedError'
                        ? 'Camera access was denied. Please allow camera permission in your browser.'
                        : (e.name === 'NotFoundError'
                            ? 'No camera was found on this device.'
                            : 'Could not start the camera: ' + e.message);
                }
            },

            async switchCamera() {
                this.facingMode = this.facingMode === 'environment' ? 'user' : 'environment';
                await this.startStream();
            },

            stopStream() {
                if (this.stream) {
                    this.stream.getTracks().forEach(track => track.stop());
                    this.stream = null;
                }
                this.streaming = false;
            },

            closeCamera() {
                this.stopStream();
                this.open = false;
                this.capturedUrl = null;
                this.error = '';
            },

            capture() {
                const video = this.$refs.video;
                if (!video.videoWidth) return;

                const canvas = document.createElement('canvas');
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(video, 0, 0);

                this.capturedUrl = canvas.toDataURL('image/jpeg', 0.92);
                this.stopStream();
            },

            async retake() {
                this.capturedUrl = null;
                await this.startStream();
            },

            async usePhoto() {
                if (!this.capturedUrl) return;

                const blob = await (await fetch(this.capturedUrl)).blob();
                const file = new File([blob], 'camera-capture.jpg', { type: 'image/jpeg' });

                const dt = new DataTransfer();
                dt.items.add(file);
                this.$refs.fileInput.files = dt.files;

                this.previewUrl = this.capturedUrl;
                this.previewLabel = 'Captured photo — will be uploaded with the form';
                this.hasExisting = false;
                this.closeCamera();
            },

            onFileChosen(event) {
                const file = event.target.files && event.target.files[0];
                if (!file) return;
                this.previewUrl = URL.createObjectURL(file);
                this.previewLabel = '“' + file.name + '” selected';
            },
        };
    }
</script>
<?php /**PATH C:\xampp\htdocs\pasabuy\pasabuy-app\resources\views/components/camera-input.blade.php ENDPATH**/ ?>