 <?php if (!empty($category)): ?>
   <div class="mb-3">
     <label class="form-label text-muted">
       Tên danh mục
     </label>

     <input type="text" class="form-control"
       value="<?= esc($category['TenDanhMuc']) ?>"
       readonly>
   </div>

   <div class="mb-3">
     <label class="form-label text-muted">
       Mô tả
     </label>

     <textarea class="form-control"
       rows="4"
       readonly><?= esc($category['MoTa'] ?? 'Chưa có mô tả') ?></textarea>
   </div>

 <?php endif; ?>