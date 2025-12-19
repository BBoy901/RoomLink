<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\User;

$agents = User::find()->where(['role' => 'agent'])->select(['username', 'id'])->indexBy('id')->column();
$statusOptions = ['active' => 'Active', 'inactive' => 'Inactive'];
?>
<div class="room-form">
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>
    
    <!-- Debug Information -->
    <?php if ($model->hasErrors()): ?>
        <div class="alert alert-danger">
            <h6>Please fix the following errors:</h6>
            <ul>
                <?php foreach ($model->getErrors() as $attribute => $errors): ?>
                    <?php foreach ($errors as $error): ?>
                        <li><?= Html::encode($model->getAttributeLabel($attribute)) ?>: <?= Html::encode($error) ?></li>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <div class="row g-3">
        <div class="col-md-6">
            <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'rent')->textInput(['type' => 'number', 'step' => '0.01', 'class' => 'form-control']) ?>
        </div>
        <div class="col-md-12">
            <?= $form->field($model, 'description')->textarea(['rows' => 4, 'class' => 'form-control']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'city')->textInput(['maxlength' => true, 'placeholder' => 'Enter city', 'class' => 'form-control'])->label('City') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'area')->textInput(['maxlength' => true, 'placeholder' => 'Enter area/neighborhood', 'class' => 'form-control'])->label('Area/Neighborhood') ?>
        </div>
        <div class="col-md-6">
            <?php if (Yii::$app->user->identity->role === 'admin'): ?>
                <?= $form->field($model, 'agent_id')->dropDownList($agents, ['prompt' => 'Select Agent', 'class' => 'form-select'])->label('Agent') ?>
            <?php elseif (Yii::$app->user->identity->role === 'agent'): ?>
                <?= $form->field($model, 'agent_id')->hiddenInput(['value' => Yii::$app->user->id])->label(false) ?>
            <?php endif; ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'amenities')->textarea(['rows' => 2, 'class' => 'form-control']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'status')->dropDownList($statusOptions, ['prompt' => 'Select Status', 'class' => 'form-select']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'type')->dropDownList([
                'single' => 'Single Room',
                'double' => 'Double Room', 
                'studio' => 'Studio',
                'apartment' => 'Apartment',
                'shared' => 'Shared Room'
            ], ['prompt' => 'Select Room Type', 'class' => 'form-select']) ?>
        </div>
        <div class="col-md-12">
            <?= $form->field($model, 'imageFiles[]')->fileInput([
                'accept' => 'image/*', 
                'multiple' => true,
                'onchange' => 'previewImages(event)', 
                'class' => 'form-control'
            ])->label('Room Images') ?>
            <small class="form-text text-muted">Recommended: JPG/PNG, max 2MB each. You can select up to 10 images.</small>
            
            <!-- Image Preview Container -->
            <div class="mt-3">
                <div id="imagePreviewContainer" class="row g-2">
                    <!-- Preview images will be displayed here -->
                </div>
            </div>

            <!-- Existing Images Display (for updates) -->
            <?php if (!$model->isNewRecord && !empty($model->roomImages)): ?>
                <div class="mt-4">
                    <h6 class="text-muted mb-3">
                        <i class="fas fa-images me-2"></i>Current Images
                    </h6>
                    <div class="row g-2">
                        <?php foreach ($model->roomImages as $image): ?>
                            <div class="col-md-3 col-sm-4 col-6">
                                <div class="position-relative">
                                    <?php
                                    $imgPath = $image->file_path;
                                    if (strpos($imgPath, 'http') !== 0 && strpos($imgPath, '/uploads/') === 0) {
                                        $imgPath = \Yii::getAlias('@web') . $imgPath;
                                    }
                                    ?>
                                    <img src="<?= Html::encode($imgPath) ?>" 
                                         class="img-thumbnail" 
                                         alt="Room image" 
                                         style="width: 100%; height: 150px; object-fit: cover;">
                                    <div class="position-absolute top-0 end-0 p-1">
                                        <button type="button" 
                                                class="btn btn-danger btn-sm" 
                                                onclick="deleteImage(<?= $image->id ?>)"
                                                title="Delete this image">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="form-group mt-4">
        <?= Html::submitButton(
            $model->isNewRecord ? '<i class="fas fa-plus me-2"></i>Create Room' : '<i class="fas fa-save me-2"></i>Update Room', 
            [
                'class' => $model->isNewRecord ? 'btn btn-success btn-lg' : 'btn btn-primary btn-lg',
                'style' => 'min-width: 200px;',
                'id' => 'submit-btn'
            ]
        ) ?>
        
        <!-- Debug Info -->
        <div class="mt-3 small text-muted">
            <p><strong>Form Status:</strong> 
                <?php if ($model->isNewRecord): ?>
                    Creating new room
                <?php else: ?>
                    Updating room #<?= $model->id ?>
                <?php endif; ?>
            </p>
            <p><strong>User Role:</strong> <?= Yii::$app->user->identity->role ?? 'Guest' ?></p>
            <p><strong>Validation:</strong> <?= $model->validate() ? 'Valid' : 'Has Errors' ?></p>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
<script>
// Form submission debugging
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.room-form form');
    const submitBtn = document.getElementById('submit-btn');
    
    console.log('Form found:', form);
    console.log('Submit button found:', submitBtn);
    
    if (form) {
        // Add form validation
        form.addEventListener('submit', function(e) {
            console.log('Form submission started');
            
            // Check if form is valid
            const requiredFields = form.querySelectorAll('input[required], select[required], textarea[required]');
            let isValid = true;
            let missingFields = [];
            
            requiredFields.forEach(function(field) {
                if (!field.value.trim()) {
                    console.log('Missing required field:', field.name, field.value);
                    missingFields.push(field.name);
                    isValid = false;
                }
            });
            
            // Check specific fields that might be required
            const titleField = form.querySelector('input[name="Room[title]"]');
            const rentField = form.querySelector('input[name="Room[rent]"]');
            const descriptionField = form.querySelector('textarea[name="Room[description]"]');
            const cityField = form.querySelector('input[name="Room[city]"]');
            const areaField = form.querySelector('input[name="Room[area]"]');
            const statusField = form.querySelector('select[name="Room[status]"]');
            const typeField = form.querySelector('select[name="Room[type]"]');
            
            if (!titleField || !titleField.value.trim()) {
                missingFields.push('title');
                isValid = false;
            }
            if (!rentField || !rentField.value.trim()) {
                missingFields.push('rent');
                isValid = false;
            }
            if (!descriptionField || !descriptionField.value.trim()) {
                missingFields.push('description');
                isValid = false;
            }
            if (!cityField || !cityField.value.trim()) {
                missingFields.push('city');
                isValid = false;
            }
            if (!areaField || !areaField.value.trim()) {
                missingFields.push('area');
                isValid = false;
            }
            if (!statusField || !statusField.value) {
                missingFields.push('status');
                isValid = false;
            }
            if (!typeField || !typeField.value) {
                missingFields.push('type');
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields: ' + missingFields.join(', '));
                console.log('Form validation failed. Missing fields:', missingFields);
                return false;
            }
            
            console.log('Form is valid, submitting...');
            // Let the form submit naturally
        });
    }
    
    if (submitBtn) {
        submitBtn.addEventListener('click', function(e) {
            console.log('Submit button clicked');
            console.log('Button text:', this.textContent);
            console.log('Button type:', this.type);
        });
    }
    
    // Add click handler to form to see if it's being triggered
    if (form) {
        form.addEventListener('click', function(e) {
            console.log('Form clicked:', e.target.tagName, e.target.name);
        });
    }
});

function previewImages(event) {
    const container = document.getElementById('imagePreviewContainer');
    container.innerHTML = ''; // Clear existing previews
    
    const files = event.target.files;
    console.log('Files selected:', files.length);
    
    for (let i = 0; i < files.length; i++) {
        const file = files[i];
        console.log('File:', file.name, 'Size:', file.size, 'Type:', file.type);
        
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const col = document.createElement('div');
            col.className = 'col-md-3 col-sm-4 col-6';
            
            col.innerHTML = `
                <div class="position-relative">
                    <img src="${e.target.result}" 
                         class="img-thumbnail" 
                         alt="Preview" 
                         style="width: 100%; height: 150px; object-fit: cover;">
                    <div class="position-absolute top-0 end-0 p-1">
                        <button type="button" 
                                class="btn btn-danger btn-sm" 
                                onclick="removePreview(this)"
                                title="Remove this image">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            `;
            
            container.appendChild(col);
        };
        
        reader.readAsDataURL(file);
    }
}

function removePreview(button) {
    const col = button.closest('.col-md-3');
    col.remove();
}

function deleteImage(imageId) {
    if (confirm('Are you sure you want to delete this image?')) {
        // Send AJAX request to delete image
        fetch(`/room/delete-image?id=${imageId}`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove the image element from DOM
                const imageElement = document.querySelector(`[onclick="deleteImage(${imageId})"]`).closest('.col-md-3');
                imageElement.remove();
                
                // Show success message
                const alert = document.createElement('div');
                alert.className = 'alert alert-success alert-dismissible fade show mt-3';
                alert.innerHTML = `
                    Image deleted successfully!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.querySelector('.room-form').insertBefore(alert, document.querySelector('.form-group'));
            } else {
                alert('Failed to delete image. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting the image.');
        });
    }
}
</script> 