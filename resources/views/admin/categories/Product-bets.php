@extends('admin.layout.app')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* Compact styles for the admin form */
.card { border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.05); margin-bottom:20px; }
.card-header { background:#f8f9fa; font-weight:600; }
label { font-weight:500; }
.thumb { width:80px; height:80px; object-fit:cover; border-radius:6px; border:1px solid #ddd; }
.image-preview { display:flex; gap:8px; align-items:center; flex-wrap:wrap; }
.preview-item { position:relative; cursor:grab; display:flex; flex-direction:column; gap:6px; align-items:center; }
.preview-item .controls { display:flex; gap:6px; }
.variant-table { font-size:13px; }
.note { font-size:12px; color:#6c757d; }
.badge-warn { background:#ffe8a8; color:#6a4b00; padding:4px 8px; border-radius:6px; }
.seo-preview { border:1px solid #e9ecef; padding:10px; border-radius:6px; }
</style>

<div class="container-fluid p-4">
  <h3 class="mb-3">Add Product — Advanced (Shopify-style)</h3>

  <form id="productForm" method="POST" action="/admin/products/save" enctype="multipart/form-data">
    @csrf

    <!-- BASIC -->
    <div class="card">
      <div class="card-header">Basic Info</div>
      <div class="card-body row g-3">
        <div class="col-md-6">
          <label for="title">Product Title</label>
          <input id="title" name="title" class="form-control" required placeholder="e.g. Classic Cotton T-Shirt">
        </div>
        <div class="col-md-6">
          <label for="subtitle">Subtitle / Vendor (optional)</label>
          <input id="subtitle" name="vendor" class="form-control" placeholder="Brand or vendor">
        </div>
        <div class="col-12">
          <label for="description">Description (rich text if integrated)</label>
          <textarea id="description" name="description" class="form-control" rows="6" placeholder="Describe product, specs, materials, shipping, returns..."></textarea>
        </div>
      </div>
    </div>

    <!-- MEDIA -->
    <div class="card">
      <div class="card-header">Media — Images / Video / 3D</div>
      <div class="card-body">
        <label class="form-label">Upload images, video, 3D models (multiple)</label>
        <input id="productImages" type="file" class="form-control" accept="image/*,video/*,.gltf,.glb" multiple>
        <div class="form-text mb-2">Drag to reorder thumbnails. Assign one or more images to each variant below.</div>
        <div id="imageList" class="image-preview mt-2" aria-live="polite"></div>
      </div>
    </div>

    <!-- PRICING -->
    <div class="card">
      <div class="card-header">Pricing & Taxes</div>
      <div class="card-body row g-3">
        <div class="col-md-3">
          <label>Price (default)</label>
          <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00">
        </div>
        <div class="col-md-3">
          <label>Compare at price</label>
          <input type="number" step="0.01" name="compare_price" class="form-control" placeholder="0.00">
        </div>
        <div class="col-md-3">
          <label>Cost per item (for profit calc)</label>
          <input type="number" step="0.01" name="cost" class="form-control" placeholder="0.00">
        </div>
        <div class="col-md-3">
          <label>Tax category</label>
          <select name="tax_category" class="form-control">
            <option value="taxable">Taxable</option>
            <option value="non_taxable">Non-taxable</option>
            <option value="reduced">Reduced</option>
          </select>
        </div>
      </div>
    </div>

    <!-- INVENTORY & SHIPPING -->
    <div class="card">
      <div class="card-header">Inventory & Shipping</div>
      <div class="card-body row g-3">
        <div class="col-md-3">
          <label>SKU (default)</label>
          <input type="text" name="sku" class="form-control" placeholder="auto-generated if blank">
        </div>
        <div class="col-md-3">
          <label>Barcode / GTIN / ISBN</label>
          <input type="text" name="barcode" class="form-control">
        </div>
        <div class="col-md-3">
          <label>Quantity in stock (default)</label>
          <input type="number" name="quantity" class="form-control" min="0" value="0">
        </div>
        <div class="col-md-3">
          <label>Track inventory?</label>
          <select name="track_inventory" class="form-control">
            <option value="yes">Yes - track</option>
            <option value="no">No - don't track</option>
          </select>
        </div>

        <div class="col-md-3">
          <label>Weight (kg)</label>
          <input type="number" step="0.001" name="weight" class="form-control">
        </div>
        <div class="col-md-3">
          <label>Dimensions (L×W×H cm)</label>
          <div class="d-flex gap-2">
            <input type="number" step="0.1" name="length" class="form-control" placeholder="L">
            <input type="number" step="0.1" name="width" class="form-control" placeholder="W">
            <input type="number" step="0.1" name="height" class="form-control" placeholder="H">
          </div>
        </div>
        <div class="col-md-3">
          <label>HS Code</label>
          <input type="text" name="hs_code" class="form-control">
        </div>
        <div class="col-md-3">
          <label>Country of origin</label>
          <input type="text" name="origin_country" class="form-control" placeholder="e.g. China">
        </div>
      </div>
    </div>

    <!-- VARIANTS -->
    <div class="card" id="variantsCard">
      <div class="card-header">Variants — Options & Matrix</div>
      <div class="card-body">
        <div class="row g-3 align-items-end">
          <div class="col-md-4">
            <label>Option 1 name</label>
            <input type="text" class="form-control option-name" placeholder="e.g. Size">
            <input type="text" class="form-control option-values mt-2" placeholder="Values — comma separated (S, M, L)">
          </div>
          <div class="col-md-4">
            <label>Option 2 name (optional)</label>
            <input type="text" class="form-control option-name" placeholder="e.g. Color">
            <input type="text" class="form-control option-values mt-2" placeholder="Values — comma separated (Red, Blue)">
          </div>
          <div class="col-md-4">
            <label>Option 3 name (optional)</label>
            <input type="text" class="form-control option-name" placeholder="e.g. Material">
            <input type="text" class="form-control option-values mt-2" placeholder="Values — comma separated (Cotton, Polyester)">
          </div>
        </div>

        <div class="mt-3 d-flex gap-2">
          <button id="generateVariants" type="button" class="btn btn-primary">Generate Variant Matrix</button>
          <button id="clearVariants" type="button" class="btn btn-outline-secondary">Clear Variants</button>
          <div class="ms-auto note">Tip: limit to 100 variant combinations for manageability; system will warn if > 200.</div>
        </div>

        <div id="variantWarn" class="mt-2"></div>

        <!-- Variant table -->
        <div id="variantTableWrap" class="mt-3" style="display:none;">
          <div class="table-responsive">
            <table id="variantTable" class="table table-bordered variant-table">
              <thead class="table-light">
                <tr>
                  <th style="min-width:200px">Variant</th>
                  <th>Image</th>
                  <th>SKU</th>
                  <th>Barcode</th>
                  <th>Price</th>
                  <th>Compare price</th>
                  <th>Cost</th>
                  <th>Qty</th>
                  <th>Track?</th>
                  <th>Weight (kg)</th>
                  <th>HS Code</th>
                  <th>Origin</th>
                  <th style="min-width:90px">Actions</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- METAFIELDS / CUSTOM -->
    <div class="card">
      <div class="card-header">Custom Fields (Metafields)</div>
      <div class="card-body">
        <div id="metaList" class="row g-2"></div>
        <div class="mt-2">
          <button id="addMeta" type="button" class="btn btn-sm btn-outline-secondary">+ Add custom field</button>
          <div class="note mt-1">Use custom fields for non-standard attributes (expiry_date, burn_time, part_number, etc.).</div>
        </div>
      </div>
    </div>

    <!-- DIGITAL -->
    <div class="card">
      <div class="card-header">Digital / Downloadable product</div>
      <div class="card-body row g-3">
        <div class="col-md-3">
          <label>Is digital?</label>
          <select id="isDigital" class="form-control" name="is_digital">
            <option value="no">No</option>
            <option value="yes">Yes — file & license</option>
          </select>
        </div>
        <div id="digitalArea" class="col-12" style="display:none;">
          <label>Upload digital file</label>
          <input type="file" name="digital_file" class="form-control">
          <label class="mt-2">License / download expiry</label>
          <input type="text" name="digital_license" class="form-control" placeholder="e.g. 30 downloads or 30 days">
        </div>
      </div>
    </div>

    <!-- SEO -->
    <div class="card">
      <div class="card-header">SEO — Meta Title & Description</div>
      <div class="card-body row g-3">
        <div class="col-md-6">
          <label>Meta title</label>
          <input id="metaTitle" name="meta_title" class="form-control" placeholder="SEO title">
        </div>
        <div class="col-md-6">
          <label>Meta description</label>
          <input id="metaDesc" name="meta_description" class="form-control" placeholder="SEO description">
        </div>
        <div class="col-12 mt-2">
          <div class="seo-preview">
            <div id="seoTitlePreview" style="font-weight:600"></div>
            <div id="seoUrlPreview" class="note">/products/<span id="seoSlugPreview"></span></div>
            <div id="seoDescPreview" class="note"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- VISIBILITY -->
    <div class="card">
      <div class="card-header">Status & Channels</div>
      <div class="card-body row g-3">
        <div class="col-md-3">
          <label>Status</label>
          <select name="status" class="form-control">
            <option value="active">Active</option>
            <option value="draft">Draft</option>
            <option value="archived">Archived</option>
          </select>
        </div>
        <div class="col-md-3">
          <label>Visibility channels</label>
          <select name="channels[]" class="form-control" multiple>
            <option value="online">Online store</option>
            <option value="pos">POS</option>
            <option value="facebook">Facebook</option>
            <option value="amazon">Amazon</option>
          </select>
        </div>
        <div class="col-md-3">
          <label>Publish at</label>
          <input type="datetime-local" name="published_at" class="form-control">
        </div>
      </div>
    </div>

    <!-- SAVE -->
    <div class="d-flex justify-content-end gap-2 mt-3">
      <a href="/admin/products" class="btn btn-outline-secondary">Cancel</a>
      <button id="saveBtn" type="submit" class="btn btn-primary">Save product</button>
    </div>
  </form>
</div>

<script>
/* ---------------------------
  Utilities
--------------------------- */
function slugify(s){ return s.toString().toLowerCase().trim()
  .replace(/\s+/g,'-').replace(/[^\w\-]+/g,'').replace(/\-\-+/g,'-').replace(/^-+|-+$/g,''); }

function cartesian(arrays){
  if(!arrays.length) return [];
  return arrays.reduce((a,b)=> a.flatMap(x=> b.map(y=> x.concat([y]))), [[]]);
}

/* ---------------------------
  Image upload + preview + reorder
--------------------------- */
let uploadedImages = []; // {id, file, url, name}
const imageList = document.getElementById('imageList');
document.getElementById('productImages').addEventListener('change', handleImageFiles);

function handleImageFiles(e){
  const files = Array.from(e.target.files);
  files.forEach(f=>{
    const id = 'img_' + Date.now() + Math.random().toString(36).slice(2,7);
    uploadedImages.push({id, file: f, url: URL.createObjectURL(f), name: f.name});
  });
  renderImageList();
  refreshVariantImageSelects();
}

function renderImageList(){
  imageList.innerHTML = '';
  uploadedImages.forEach((img, idx)=>{
    const div = document.createElement('div');
    div.className = 'preview-item';
    div.draggable = true;
    div.dataset.id = img.id;
    div.innerHTML = `
      <img src="${img.url}" class="thumb" alt="${img.name}">
      <div class="controls">
        <button type="button" class="btn btn-sm btn-outline-danger" data-action="remove">Del</button>
        <button type="button" class="btn btn-sm btn-outline-secondary" data-action="move-left">⬅</button>
        <button type="button" class="btn btn-sm btn-outline-secondary" data-action="move-right">➡</button>
      </div>
      <div class="note" style="max-width:90px">${img.name}</div>
    `;
    // event listeners for remove and move
    div.querySelector('[data-action="remove"]').addEventListener('click', ()=> {
      uploadedImages = uploadedImages.filter(x=> x.id !== img.id);
      renderImageList(); refreshVariantImageSelects();
    });
    div.querySelector('[data-action="move-left"]').addEventListener('click', ()=> {
      if(idx===0) return;
      const a = uploadedImages[idx-1]; uploadedImages[idx-1] = img; uploadedImages[idx] = a;
      renderImageList(); refreshVariantImageSelects();
    });
    div.querySelector('[data-action="move-right"]').addEventListener('click', ()=> {
      if(idx===uploadedImages.length-1) return;
      const a = uploadedImages[idx+1]; uploadedImages[idx+1] = img; uploadedImages[idx] = a;
      renderImageList(); refreshVariantImageSelects();
    });

    // drag events for reorder
    div.addEventListener('dragstart', (ev)=>{
      ev.dataTransfer.setData('text/plain', img.id);
    });
    div.addEventListener('dragover', (ev)=> ev.preventDefault());
    div.addEventListener('drop', (ev)=>{
      ev.preventDefault();
      const draggedId = ev.dataTransfer.getData('text/plain');
      const dropId = img.id;
      const di = uploadedImages.findIndex(x=> x.id===draggedId);
      const dj = uploadedImages.findIndex(x=> x.id===dropId);
      if(di>-1 && dj>-1){
        const tmp = uploadedImages[di]; uploadedImages.splice(di,1); uploadedImages.splice(dj,0,tmp);
        renderImageList(); refreshVariantImageSelects();
      }
    });

    imageList.appendChild(div);
  });
}

/* ---------------------------
  Variants: generate matrix & render
--------------------------- */
const generateBtn = document.getElementById('generateVariants');
const clearBtn = document.getElementById('clearVariants');
const variantTableWrap = document.getElementById('variantTableWrap');
const variantTableBody = document.querySelector('#variantTable tbody');
const variantWarn = document.getElementById('variantWarn');

generateBtn.addEventListener('click', ()=> {
  const title = document.getElementById('title').value || 'product';
  const optionNames = Array.from(document.querySelectorAll('.option-name')).map(x=> x.value.trim()).filter(Boolean);
  const optionValStrs = Array.from(document.querySelectorAll('.option-values')).map(x=> x.value.trim());
  const optionValues = optionValStrs.slice(0, optionNames.length).map(s => s ? s.split(',').map(v=> v.trim()).filter(Boolean) : []);
  // security: only accept up to 3 option names
  if(optionNames.length > 3){ alert('Only up to 3 options are supported.'); return; }
  // if no options, hide variant table
  if(optionNames.length===0 || optionValues.every(a=> a.length===0)){
    variantWarn.innerHTML = '<div class="note">No variant options provided — product will have a single default variant.</div>';
    variantTableWrap.style.display = 'none';
    variantTableBody.innerHTML = '';
    return;
  }
  // Replace empty arrays with single empty so cartesian works
  const arrays = optionValues.slice(0,3).map(arr=> arr.length ? arr : []);
  const combos = cartesian(arrays);
  const maxAllowed = 500;
  if(combos.length > maxAllowed){
    variantWarn.innerHTML = `<div class="badge-warn p-2">Warning: ${combos.length} combinations — reduce option values (limit ${maxAllowed}).</div>`;
  } else { variantWarn.innerHTML=''; }

  // build variant objects
  const variants = combos.map(vals => {
    const labelParts = vals.map((v,i)=> `${optionNames[i]}: ${v}`);
    const skuAuto = slugify(title).slice(0,40) + '-' + slugify(vals.join('-')).slice(0,60);
    return {
      id: 'var_' + Math.random().toString(36).slice(2,9),
      option_values: vals,
      option_names: optionNames,
      label: labelParts.join(' / '),
      sku: skuAuto,
      barcode:'',
      price:'',
      compare_price:'',
      cost:'',
      qty:0,
      track:true,
      weight:'',
      hs_code:'',
      origin:'',
      image_id: ''
    };
  });

  renderVariantTable(variants);
});

clearBtn.addEventListener('click', ()=> {
  variantTableBody.innerHTML = '';
  variantTableWrap.style.display = 'none';
  variantWarn.innerHTML = '';
});

/* render variant rows */
function renderVariantTable(variants){
  variantTableBody.innerHTML = '';
  variantTableWrap.style.display = variants.length ? 'block' : 'none';

  variants.forEach((v, idx) => {
    const tr = document.createElement('tr');
    tr.dataset.varid = v.id;
    tr.innerHTML = `
      <td><div style="min-width:200px">${v.label}<input type="hidden" name="variants[${idx}][label]" value="${v.label}"><input type="hidden" name="variants[${idx}][options]" value="${JSON.stringify(v.option_values)}"></div></td>
      <td>
        <select name="variants[${idx}][image_id]" class="form-select form-select-sm variant-image-select">
          <option value="">— none —</option>
        </select>
      </td>
      <td><input type="text" name="variants[${idx}][sku]" class="form-control form-control-sm" value="${v.sku}"></td>
      <td><input type="text" name="variants[${idx}][barcode]" class="form-control form-control-sm" value=""></td>
      <td><input type="number" step="0.01" name="variants[${idx}][price]" class="form-control form-control-sm" value="${v.price}"></td>
      <td><input type="number" step="0.01" name="variants[${idx}][compare_price]" class="form-control form-control-sm" value="${v.compare_price}"></td>
      <td><input type="number" step="0.01" name="variants[${idx}][cost]" class="form-control form-control-sm" value="${v.cost}"></td>
      <td><input type="number" name="variants[${idx}][qty]" class="form-control form-control-sm" value="${v.qty}"></td>
      <td>
        <select name="variants[${idx}][track]" class="form-select form-select-sm">
          <option value="1" selected>Yes</option>
          <option value="0">No</option>
        </select>
      </td>
      <td><input type="number" step="0.001" name="variants[${idx}][weight]" class="form-control form-control-sm" value=""></td>
      <td><input type="text" name="variants[${idx}][hs_code]" class="form-control form-control-sm" value=""></td>
      <td><input type="text" name="variants[${idx}][origin]" class="form-control form-control-sm" value=""></td>
      <td><button type="button" class="btn btn-sm btn-outline-danger remove-variant">Remove</button></td>
    `;
    variantTableBody.appendChild(tr);
  });

  refreshVariantImageSelects();

  // add listeners for remove
  variantTableBody.querySelectorAll('.remove-variant').forEach(btn=>{
    btn.addEventListener('click', (ev)=>{
      ev.target.closest('tr').remove();
    });
  });
}

/* populate image selects for variants */
function refreshVariantImageSelects(){
  document.querySelectorAll('.variant-image-select').forEach(sel=>{
    const cur = sel.value;
    sel.innerHTML = `<option value="">— none —</option>`;
    uploadedImages.forEach(img=>{
      const o = document.createElement('option');
      o.value = img.id;
      o.textContent = img.name;
      sel.appendChild(o);
    });
    if(cur) sel.value = cur;
  });
}

/* ---------------------------
  Meta fields
--------------------------- */
document.getElementById('addMeta').addEventListener('click', ()=>{
  const idx = document.querySelectorAll('#metaList .meta-row').length;
  const div = document.createElement('div'); div.className = 'meta-row col-12 d-flex gap-2 mb-2';
  div.innerHTML = `
    <input name="meta[${idx}][key]" class="form-control" placeholder="Key (e.g. part_number)">
    <input name="meta[${idx}][value]" class="form-control" placeholder="Value">
    <button type="button" class="btn btn-danger btn-sm remove-meta">X</button>
  `;
  document.getElementById('metaList').appendChild(div);
  div.querySelector('.remove-meta').addEventListener('click', ()=> div.remove());
});

/* ---------------------------
  SEO preview sync
--------------------------- */
const metaTitle = document.getElementById('metaTitle'), metaDesc = document.getElementById('metaDesc'), seoTitlePreview = document.getElementById('seoTitlePreview'), seoDescPreview = document.getElementById('seoDescPreview'), seoSlugPreview = document.getElementById('seoSlugPreview');
document.getElementById('title').addEventListener('input', e=> { seoSlugPreview.textContent = slugify(e.target.value); });
[metaTitle, metaDesc].forEach(el=> el.addEventListener('input', ()=>{
  seoTitlePreview.textContent = metaTitle.value || document.getElementById('title').value || '';
  seoDescPreview.textContent = metaDesc.value || '';
}));

/* ---------------------------
  Toggle digital area
--------------------------- */
document.getElementById('isDigital').addEventListener('change', e=>{
  document.getElementById('digitalArea').style.display = e.target.value === 'yes' ? 'block' : 'none';
});

/* ---------------------------
  Submit handler: prepare FormData (images + variants JSON)
--------------------------- */
document.getElementById('productForm').addEventListener('submit', function(ev){
  // On your backend you can accept regular form + files. This demo uses regular POST, so we let browser handle it.
  // If you prefer AJAX, you can build FormData manually here and POST via fetch.
  // We also auto-attach order of images (reordered list) and variant image mapping.
  // Append hidden inputs representing ordered image ids for server
  const imgsInput = document.createElement('input'); imgsInput.type='hidden'; imgsInput.name='image_order';
  imgsInput.value = uploadedImages.map(i=> i.name).join(',');
  this.appendChild(imgsInput);

  // Build JSON for variants if any
  const variantRows = Array.from(document.querySelectorAll('#variantTable tbody tr'));
  if(variantRows.length){
    const variantsData = variantRows.map((tr, idx)=>{
      const data = {};
      ['label','sku','barcode','price','compare_price','cost','qty','track','weight','hs_code','origin'].forEach((field,i)=>{
        const el = tr.querySelector(`[name="variants[${idx}][${field}]"]`);
        data[field] = el ? el.value : '';
      });
      const imgSel = tr.querySelector(`[name="variants[${idx}][image_id]"]`);
      data.image_id = imgSel ? imgSel.value : '';
      // parse options
      const optHidden = tr.querySelector(`[name="variants[${idx}][options]"]`);
      data.options = optHidden ? JSON.parse(optHidden.value) : [];
      return data;
    });
    const inpt = document.createElement('input'); inpt.type='hidden'; inpt.name='variants_json'; inpt.value = JSON.stringify(variantsData);
    this.appendChild(inpt);
  }

  // append files in current order to form so server receives them in that order
  // (Note: browser default will also send files from file input; adding cloned file inputs is an option for strict ordering)
  // For now let default file input send; if you need strict server mapping, build FormData via JS and AJAX here instead.

  // final: allow normal submit
});
</script>
@endsection
