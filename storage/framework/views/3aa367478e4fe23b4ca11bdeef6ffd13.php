<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Judul program</label>
                <input name="title" value="<?php echo e(old('title', $program->title)); ?>" class="form-control"
               maxlength="255" data-rule="program-title" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Jenis</label>
        <select name="type" class="form-select" required>
            <?php $__currentLoopData = \App\Models\Program::TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($k); ?>" <?php if(old('type', $program->type) === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" rows="5" class="form-control" data-rule="meaningful-text" data-min-letters="10" required><?php echo e(old('description', $program->description)); ?></textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label">Kuota</label>
        <input type="number" min="1" max="10000" step="1" name="quota" value="<?php echo e(old('quota', $program->quota)); ?>" class="form-control" required>
<div class="form-text">Jumlah peserta yang bisa diterima, 1 sampai 10.000 orang.</div>
    </div>
    <div class="col-md-4">
        <label class="form-label">Deadline pendaftaran</label>
        <input type="date" name="deadline" value="<?php echo e(old('deadline', $program->deadline?->format('Y-m-d'))); ?>" class="form-control"
               min="<?php echo e($program->exists ? '' : now()->toDateString()); ?>" required>
    </div>
    <div class="col-md-4 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
            <input type="hidden" name="is_open" value="0">
            <input class="form-check-input" type="checkbox" name="is_open" value="1" id="is_open" <?php if(old('is_open', $program->is_open)): echo 'checked'; endif; ?>>
            <label class="form-check-label" for="is_open">Pendaftaran dibuka</label>
        </div>
    </div>
        <div class="col-md-6">
        <label class="form-label">Sasaran pendaftar</label>
        <select name="audience" class="form-select" required>
            <?php $__currentLoopData = \App\Models\Program::AUDIENCES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($k); ?>" <?php if(old('audience', $program->audience ?? 'internal') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <div class="form-text">Program tetap terlihat oleh mahasiswa kampus lain. Pilihan ini menentukan siapa yang boleh mendaftar.</div>
    </div>
    <div class="col-12">
        <label class="form-label">Syarat</label>
        <textarea name="requirements" rows="4" class="form-control" placeholder="Satu syarat per baris" data-rule="meaningful-text" data-min-letters="5" required><?php echo e(old('requirements', $program->requirements)); ?></textarea>
    </div>
    <div class="col-12">
        <label class="form-label">Tautan / keterangan mitra <span class="text-muted">(opsional)</span></label>
        <textarea name="partner_info" rows="2" class="form-control" placeholder="mis. PT Contoh Jaya — www.contoh.co.id"><?php echo e(old('partner_info', $program->partner_info)); ?></textarea>
    </div>
</div>
<?php /**PATH D:\CELS\resources\views/kampus/programs/_form.blade.php ENDPATH**/ ?>