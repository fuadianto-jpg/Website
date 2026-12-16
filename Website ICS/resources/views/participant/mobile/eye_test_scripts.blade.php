<script>
    // --- Eye Test Logic ---
    const gridBoxes = [
        // Row 1 (bg: #e5e5e5)
        { val: '2', bg: '#e5e5e5', color: '#999999' },
        { val: '7', bg: '#e5e5e5', color: '#a3a3a3' },
        { val: '8', bg: '#e5e5e5', color: '#b3b3b3' },
        { val: '2', bg: '#e5e5e5', color: '#d9d9d9' }, 
        { val: '1', bg: '#e5e5e5', color: '#ffffff' },

        // Row 2 (bg: #cccccc)
        { val: '23', bg: '#cccccc', color: '#8c8c8c' },
        { val: '6',  bg: '#cccccc', color: '#a6a6a6' },
        { val: '4',  bg: '#cccccc', color: '#c0c0c0' }, 
        { val: '32', bg: '#cccccc', color: '#e6e6e6' },
        { val: '5',  bg: '#cccccc', color: '#ffffff' },

        // Row 3 (bg: #8c8c8c)
        { val: '5',  bg: '#8c8c8c', color: '#333333' },
        { val: '4',  bg: '#8c8c8c', color: '#808080' }, 
        { val: '65', bg: '#8c8c8c', color: '#999999' },
        { val: '65', bg: '#8c8c8c', color: '#d9d9d9' },
        { val: '46', bg: '#8c8c8c', color: '#ffffff' },

        // Row 4 (bg: #595959)
        { val: '1',   bg: '#595959', color: '#1a1a1a' },
        { val: '64',  bg: '#595959', color: '#4d4d4d' }, 
        { val: '32',  bg: '#595959', color: '#808080' },
        { val: '542', bg: '#595959', color: '#a6a6a6' },
        { val: '64',  bg: '#595959', color: '#cccccc' },

        // Row 5 (bg: #333333)
        { val: '46', bg: '#333333', color: '#000000' },
        { val: '6',  bg: '#333333', color: '#262626' }, 
        { val: '35', bg: '#333333', color: '#737373' },
        { val: '46', bg: '#333333', color: '#999999' },
        { val: '63', bg: '#333333', color: '#cccccc' }
    ];

    let currentEyeTestIndex = 0;
    let eyeTestAnswers = [];
    let eyeTestScore = 0;

    function openEyeTestModal() {
        document.getElementById('eye-test-modal').classList.remove('hidden');
        document.getElementById('eye-test-modal').classList.add('flex');
        
        document.getElementById('eye-test-intro').classList.remove('hidden');
        document.getElementById('eye-test-game').classList.add('hidden');
        document.getElementById('eye-test-game').classList.remove('flex');
        document.getElementById('eye-test-result').classList.add('hidden');
    }

    function closeEyeTestModal() {
        document.getElementById('eye-test-modal').classList.add('hidden');
        document.getElementById('eye-test-modal').classList.remove('flex');
    }

    function startEyeTest() {
        document.getElementById('eye-test-intro').classList.add('hidden');
        document.getElementById('eye-test-game').classList.remove('hidden');
        document.getElementById('eye-test-game').classList.add('flex');
        
        currentEyeTestIndex = 0;
        eyeTestAnswers = [];
        eyeTestScore = 0;
        
        renderEyeTestGrid();
        highlightCurrentBox();
    }

    function renderEyeTestGrid() {
        const grid = document.getElementById('eye-test-grid');
        grid.innerHTML = '';
        
        gridBoxes.forEach((box, index) => {
            const div = document.createElement('div');
            div.id = 'eye-box-' + index;
            div.className = 'flex items-center justify-center font-bold text-2xl sm:text-4xl md:text-5xl h-16 sm:h-24 md:h-28 select-none transition-all border border-transparent';
            div.style.backgroundColor = box.bg;
            div.style.color = box.color;
            div.innerText = box.val;
            grid.appendChild(div);
        });
    }

    function highlightCurrentBox() {
        if (currentEyeTestIndex >= gridBoxes.length) {
            endEyeTest();
            return;
        }
        
        for(let i=0; i<gridBoxes.length; i++) {
            const box = document.getElementById('eye-box-' + i);
            if(box) {
                box.classList.remove('ring-4', 'ring-primary', 'z-10', 'relative', 'border-transparent');
                if (i !== currentEyeTestIndex) {
                    box.classList.add('border-black/10');
                }
            }
        }
        
        const currentBox = document.getElementById('eye-box-' + currentEyeTestIndex);
        if(currentBox) {
            currentBox.classList.remove('border-black/10');
            currentBox.classList.add('ring-4', 'ring-primary', 'z-10', 'relative');
        }
        
        document.getElementById('eye-test-current-box-label').innerText = (currentEyeTestIndex + 1);
        const input = document.getElementById('eye-test-input');
        input.value = '';
        input.focus();
    }

    function handleEyeTestEnter(e) {
        if (e.key === 'Enter') {
            submitEyeTestGridAnswer();
        }
    }

    function submitEyeTestGridAnswer() {
        const input = document.getElementById('eye-test-input').value.trim();
        eyeTestAnswers[currentEyeTestIndex] = input;
        
        currentEyeTestIndex++;
        highlightCurrentBox();
    }

    function endEyeTest() {
        document.getElementById('eye-test-game').classList.add('hidden');
        document.getElementById('eye-test-game').classList.remove('flex');
        
        let correctCount = 0;
        for(let i=0; i<gridBoxes.length; i++) {
            if(eyeTestAnswers[i] === gridBoxes[i].val) {
                correctCount++;
            }
        }
        
        eyeTestScore = correctCount;
        
        document.getElementById('eye-test-result').classList.remove('hidden');
        document.getElementById('eye-test-final-score').innerText = correctCount;
    }

    function saveEyeTestResult() {
        const btn = document.getElementById('btn-save-eye-test');
        btn.innerText = 'Menyimpan...';
        btn.disabled = true;
        
        fetch('{{ route("participant.save_eye_test", $activeReg->id) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                score: eyeTestScore
            })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                window.location.reload();
            } else {
                alert('Gagal menyimpan nilai.');
                btn.innerText = 'Simpan Nilai';
                btn.disabled = false;
            }
        })
        .catch(err => {
            console.error(err);
            alert('Terjadi kesalahan jaringan.');
            btn.innerText = 'Simpan Nilai';
            btn.disabled = false;
        });
    }

    // --- Color Blindness Logic ---
    const colorTestPlates = [
        { url: "{{ asset('images/ishihara/1.jpg') }}", answer: '12' },
        { url: "{{ asset('images/ishihara/2.jpg') }}", answer: '8' },
        { url: "{{ asset('images/ishihara/3.jpg') }}", answer: '6' },
        { url: "{{ asset('images/ishihara/4.jpg') }}", answer: '29' },
        { url: "{{ asset('images/ishihara/5.jpg') }}", answer: '57' },
        { url: "{{ asset('images/ishihara/6.jpg') }}", answer: '5' },
        { url: "{{ asset('images/ishihara/7.jpg') }}", answer: '3' },
        { url: "{{ asset('images/ishihara/8.jpg') }}", answer: '15' },
        { url: "{{ asset('images/ishihara/9.jpg') }}", answer: '74' },
        { url: "{{ asset('images/ishihara/10.jpg') }}", answer: '2' },
        { url: "{{ asset('images/ishihara/11.jpg') }}", answer: '6' },
        { url: "{{ asset('images/ishihara/12.jpg') }}", answer: '97' }
    ];

    let currentColorTestIndex = 0;
    let colorTestCorrectCount = 0;
    let colorTestScore = 0;

    function openColorTestModal() {
        document.getElementById('color-test-modal').classList.remove('hidden');
        document.getElementById('color-test-modal').classList.add('flex');
        
        document.getElementById('color-test-intro').classList.remove('hidden');
        document.getElementById('color-test-game').classList.add('hidden');
        document.getElementById('color-test-game').classList.remove('flex');
        document.getElementById('color-test-result').classList.add('hidden');
    }

    function closeColorTestModal() {
        document.getElementById('color-test-modal').classList.add('hidden');
        document.getElementById('color-test-modal').classList.remove('flex');
    }

    function startColorTest() {
        document.getElementById('color-test-intro').classList.add('hidden');
        document.getElementById('color-test-game').classList.remove('hidden');
        document.getElementById('color-test-game').classList.add('flex');
        
        currentColorTestIndex = 0;
        colorTestCorrectCount = 0;
        colorTestScore = 0;
        
        loadColorTestImage();
    }

    function loadColorTestImage() {
        if (currentColorTestIndex >= colorTestPlates.length) {
            endColorTest();
            return;
        }
        
        document.getElementById('color-test-current-label').innerText = (currentColorTestIndex + 1);
        const img = document.getElementById('color-test-image');
        
        // Reset element in case error state overrode it
        img.style.display = 'block';
        const container = img.parentElement;
        if (!container.contains(img)) {
            container.innerHTML = '';
            container.appendChild(img);
        }

        // Handle error by showing alt text prominently
        img.onerror = function() {
            img.style.display = 'none';
            container.innerHTML = '<div class="text-center p-4 text-on-surface-variant">Gambar Pelat ' + (currentColorTestIndex + 1) + ' gagal dimuat. Kosongkan isian lalu lanjut.</div>';
        };
        img.src = colorTestPlates[currentColorTestIndex].url;
        
        const input = document.getElementById('color-test-input');
        input.value = '';
        input.focus();
    }

    function handleColorTestEnter(e) {
        if (e.key === 'Enter') {
            submitColorTestAnswer();
        }
    }

    function submitColorTestAnswer() {
        const input = document.getElementById('color-test-input').value.trim();
        const correctAnswer = colorTestPlates[currentColorTestIndex].answer;
        
        if (input === correctAnswer) {
            colorTestCorrectCount++;
        }
        
        currentColorTestIndex++;
        loadColorTestImage();
    }

    function endColorTest() {
        colorTestScore = Math.round((colorTestCorrectCount / colorTestPlates.length) * 100);

        document.getElementById('color-test-game').classList.add('hidden');
        document.getElementById('color-test-game').classList.remove('flex');
        
        document.getElementById('color-test-result').classList.remove('hidden');
        document.getElementById('color-test-final-score').innerText = colorTestScore;
        document.getElementById('color-test-correct-count').innerText = colorTestCorrectCount;
    }

    function saveColorTestResult() {
        const btn = document.getElementById('btn-save-color-test');
        btn.innerText = 'Menyimpan...';
        btn.disabled = true;
        
        fetch('{{ route("participant.save_color_blindness", $activeReg->id) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                score: colorTestScore
            })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                window.location.reload();
            } else {
                alert('Gagal menyimpan nilai.');
                btn.innerText = 'Simpan Nilai';
                btn.disabled = false;
            }
        })
        .catch(err => {
            console.error(err);
            alert('Terjadi kesalahan jaringan.');
            btn.innerText = 'Simpan Nilai';
            btn.disabled = false;
        });
    }

    // --- Near Vision Logic ---
    let nvGlassesUsed = false;
    let nvGeneratedCode = '';
    let nvResultStatus = 1; // 1 = Pass, 0 = Fail
    let nvCurrentStepIndex = 0;

    const nvSteps = [
        {
            name: 'J-3',
            fontSize: '12px',
            textBefore: 'She saw me and thought I made a most awkward appearance. Then I turned and went down Chestnut Street and a part of Walnut Street, eating my roll all ',
            textAfter: ' the way, and found myself again at Market Street wharf near the boat I came in. Being filled with of my rolls, I gave the other two to a woman and her children.'
        },
        {
            name: 'J-2',
            fontSize: '10px',
            textBefore: 'Not knowing the different of money and the greater cheapness, I bade him give me three penny worth of any sort. He gave me three puffy rolls. I was surprised at the quantity but ',
            textAfter: ' took it, and having no room in my pockets, I walked off with a roll under each arm. Thus I went up Market Street as far as Fourth Street, passing by the house of Mr. Reed, my future wife\'s father.'
        },
        {
            name: 'J-1',
            fontSize: '8.5px',
            textBefore: 'I was dirty from my journey, and I know no soul nor where to look for lodging. I was very hungry, and my whole stock of cash consisted of a Dutch dollar, and about a shilling. ',
            textAfter: ' market house I met a boy with bread. I had made many a meal on bread, and asked him where he got it. I then went to the baker\'s and asked for biscuit such we have in Boston.'
        }
    ];

    function openNearVisionModal() {
        document.getElementById('near-vision-modal').classList.remove('hidden');
        document.getElementById('near-vision-modal').classList.add('flex');
        
        document.getElementById('nv-intro').classList.remove('hidden');
        document.getElementById('nv-game').classList.add('hidden');
        document.getElementById('nv-game').classList.remove('flex');
        document.getElementById('nv-result').classList.add('hidden');
    }

    function closeNearVisionModal() {
        document.getElementById('near-vision-modal').classList.add('hidden');
        document.getElementById('near-vision-modal').classList.remove('flex');
    }

    function generateRandomNVCode() {
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        let code = '';
        for (let i = 0; i < 4; i++) {
            code += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        return code;
    }

    function startNearVisionTest() {
        const glassesRadio = document.querySelector('input[name="nv_glasses"]:checked');
        nvGlassesUsed = glassesRadio && glassesRadio.value === 'yes';
        
        document.getElementById('nv-intro').classList.add('hidden');
        document.getElementById('nv-game').classList.remove('hidden');
        document.getElementById('nv-game').classList.add('flex');
        
        nvCurrentStepIndex = 0;
        loadNVStep();
    }

    function loadNVStep() {
        const step = nvSteps[nvCurrentStepIndex];
        
        document.getElementById('nv-current-step-label').innerText = step.name;
        
        const container = document.getElementById('nv-text-container');
        container.style.fontSize = step.fontSize;
        
        document.getElementById('nv-text-before').innerText = step.textBefore;
        document.getElementById('nv-text-after').innerText = step.textAfter;
        
        nvGeneratedCode = generateRandomNVCode();
        
        const highlight = document.getElementById('nv-verification-highlight');
        highlight.innerText = '[' + nvGeneratedCode + ']';
        highlight.style.fontSize = step.fontSize;
        
        const input = document.getElementById('nv-input');
        input.value = '';
        
        // Show/hide the wear glasses suggestion trigger if they aren't wearing glasses yet
        const failBtn = document.getElementById('nv-fail-trigger');
        if (nvGlassesUsed) {
            failBtn.innerText = "Teks tidak terbaca bahkan dengan kacamata";
        } else {
            failBtn.innerText = "Teks tidak terbaca (Butuh kacamata baca)";
        }
        
        setTimeout(() => {
            input.focus();
        }, 100);
    }

    function handleNearVisionEnter(e) {
        if (e.key === 'Enter') {
            submitNearVisionAnswer();
        }
    }

    function submitNearVisionAnswer() {
        const input = document.getElementById('nv-input').value.trim().toUpperCase();
        
        if (input === nvGeneratedCode) {
            if (nvCurrentStepIndex < nvSteps.length - 1) {
                // Move to next Jaeger level (e.g. J-3 -> J-2 -> J-1)
                nvCurrentStepIndex++;
                loadNVStep();
            } else {
                nvResultStatus = 1; // Passed J-1
                endNearVisionTest();
            }
        } else {
            alert('Kode tidak cocok. Silakan periksa kembali ketajaman membaca Anda.');
        }
    }

    function handleNearVisionFail() {
        if (!nvGlassesUsed) {
            // Suggest corrective lenses
            alert('Anda disarankan menggunakan kacamata baca / lensa korektif untuk melanjutkan tes Near Vision J-1 ini.');
            document.querySelector('input[name="nv_glasses"][value="yes"]').checked = true;
            nvGlassesUsed = true;
            nvCurrentStepIndex = 0; // Restart from J-3 with glasses
            loadNVStep();
        } else {
            // Fails even with glasses
            if(confirm('Apakah Anda ingin membatalkan tes karena tidak dapat membaca teks Jaeger? (Peserta harus bisa membaca J-1 dengan/tanpa alat bantu untuk lulus sertifikasi).')) {
                closeNearVisionModal();
            }
        }
    }

    function endNearVisionTest() {
        document.getElementById('nv-game').classList.add('hidden');
        document.getElementById('nv-game').classList.remove('flex');
        
        document.getElementById('nv-result').classList.remove('hidden');
        
        const textEl = document.getElementById('nv-result-text');
        if (nvGlassesUsed) {
            textEl.innerHTML = 'Hasil: <strong class="text-primary">Lulus dengan Alat Bantu (Correction Lens)</strong>';
        } else {
            textEl.innerHTML = 'Hasil: <strong class="text-primary">Lulus Tanpa Alat Bantu</strong>';
        }
    }

    function saveNearVisionResult() {
        const btn = document.getElementById('btn-save-nv');
        btn.innerText = 'Menyimpan...';
        btn.disabled = true;
        
        fetch('{{ route("participant.save_near_vision", $activeReg->id) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                score: nvResultStatus,
                corrected: nvGlassesUsed ? 1 : 0
            })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                window.location.reload();
            } else {
                alert('Gagal menyimpan nilai.');
                btn.innerText = 'Simpan Nilai';
                btn.disabled = false;
            }
        })
        .catch(err => {
            console.error(err);
            alert('Terjadi kesalahan jaringan.');
            btn.innerText = 'Simpan Nilai';
            btn.disabled = false;
        });
    }
</script>
