@php
  /** @var \App\Models\Animal|null $animal */
  $animal = $animal ?? null;
  $selectedSpecies = old('species', $animal?->species);
  $selectedBreed = old('breed', $animal?->breed);
  $selectedSex = old('sex', $animal?->sex);
  $selectedStatus = old('status', $animal?->status ?? 'active');
@endphp

@if ($errors->any())
  <div class="error" style="margin-bottom: 12px;">
    <ul style="margin:0; padding-left: 18px;">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="row" style="grid-template-columns: repeat(2, minmax(0,1fr));">
  <div>
    <label for="animal_code">個体コード</label>
    <input id="animal_code" name="animal_code" value="{{ old('animal_code', $animal?->animal_code) }}" {{ $animal ? 'readonly' : '' }} required>
  </div>
  <div>
    <label for="name">名前</label>
    <input id="name" name="name" value="{{ old('name', $animal?->name) }}" required>
  </div>
  <div>
    <label for="species">種別</label>
    <select id="species" name="species" required>
      <option value="">選択してください</option>
      @foreach(array_keys($speciesBreeds) as $species)
        <option value="{{ $species }}" @selected($selectedSpecies === $species)>{{ $species }}</option>
      @endforeach
    </select>
  </div>
  <div>
    <label for="breed">品種</label>
    <select id="breed" name="breed" required data-selected="{{ $selectedBreed }}">
      <option value="">先に種別を選択してください</option>
    </select>
  </div>
  <div>
    <label for="sex">性別</label>
    <select id="sex" name="sex" required>
      <option value="">選択してください</option>
      @foreach($sexOptions as $sexCode => $sexName)
        <option value="{{ $sexCode }}" @selected($selectedSex === $sexCode)>{{ $sexName }}</option>
      @endforeach
    </select>
  </div>
  <div>
    <label for="status">ステータス</label>
    <select id="status" name="status" required>
      @foreach($statusOptions as $statusCode => $statusName)
        <option value="{{ $statusCode }}" @selected($selectedStatus === $statusCode)>{{ $statusName }}</option>
      @endforeach
    </select>
  </div>
  <div>
    <label for="birth_date">生年月日</label>
    <input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date', optional($animal?->birth_date)->format('Y-m-d')) }}">
  </div>
  <div>
    <label for="microchip_no">マイクロチップ番号</label>
    <input id="microchip_no" name="microchip_no" value="{{ old('microchip_no', $animal?->microchip_no) }}">
  </div>
  <div style="grid-column: 1 / -1;">
    <label for="photo">現在写真</label>
    <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp">
    <p class="muted" style="margin: 6px 0 0;">対応形式: JPEG / PNG / WEBP（最大 5MB）</p>

    @if($animal?->photo_path)
      <div style="margin-top: 10px;">
        <img
          src="{{ route('animals.photo', $animal) }}?v={{ optional($animal->updated_at)->timestamp }}"
          alt="{{ $animal->name }} の写真"
          style="width: 220px; max-width: 100%; border-radius: 10px; border: 1px solid var(--border); display:block;"
        >
        <label style="margin-top: 10px; display: inline-flex; align-items: center; gap: 8px; font-weight: 500; color: var(--text);">
          <input type="checkbox" name="remove_photo" value="1" @checked((bool) old('remove_photo')) style="width:auto;">
          現在の写真を削除する
        </label>
      </div>
    @endif
  </div>
  <div style="grid-column: 1 / -1;">
    <label for="memo">メモ</label>
    <textarea id="memo" name="memo">{{ old('memo', $animal?->memo) }}</textarea>
  </div>
</div>

<div class="actions" style="margin-top: 14px;">
  <button class="btn btn-primary" type="submit">保存</button>
  <a class="btn btn-secondary" href="{{ route('animals.index') }}">戻る</a>
</div>

<script>
(() => {
  const taxonomy = @json($speciesBreeds, JSON_UNESCAPED_UNICODE);
  const speciesSelect = document.getElementById('species');
  const breedSelect = document.getElementById('breed');
  const initialBreed = breedSelect.dataset.selected || '';

  function populateBreeds(selectedBreed = '') {
    const species = speciesSelect.value;
    const breeds = taxonomy[species] || [];
    breedSelect.innerHTML = '';

    if (breeds.length === 0) {
      const emptyOption = document.createElement('option');
      emptyOption.value = '';
      emptyOption.textContent = '選択可能な品種がありません';
      breedSelect.appendChild(emptyOption);
      return;
    }

    const placeholder = document.createElement('option');
    placeholder.value = '';
    placeholder.textContent = '選択してください';
    breedSelect.appendChild(placeholder);

    breeds.forEach((breed) => {
      const option = document.createElement('option');
      option.value = breed;
      option.textContent = breed;
      if (breed === selectedBreed) {
        option.selected = true;
      }
      breedSelect.appendChild(option);
    });
  }

  speciesSelect.addEventListener('change', () => populateBreeds(''));
  populateBreeds(initialBreed);
})();
</script>
