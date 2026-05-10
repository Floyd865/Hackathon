@extends('layouts.app')

@section('title','Ajouter un enfant')

@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold">Ajouter un enfant</h1>

    <form method="POST" action="{{ route('children.store') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium">Prénom</label>
            <input name="first_name" class="mt-1 block w-full border rounded p-2" required>
        </div>
        <div>
            <label class="block text-sm font-medium">Nom</label>
            <input name="last_name" class="mt-1 block w-full border rounded p-2" required>
        </div>
        <div>
            <label class="block text-sm font-medium">Date de naissance</label>
            <input type="date" name="birth_date" class="mt-1 block w-full border rounded p-2">
        </div>
        <div>
            <label class="block text-sm font-medium">Classe</label>
            <input name="class" class="mt-1 block w-full border rounded p-2">
        </div>

        <!-- School selection -->
        <div>
            <label class="block text-sm font-medium">Écoles de l'enfant</label>
            <input id="school-search" placeholder="Rechercher une école (nom, adresse)" class="mt-1 block w-full border rounded p-2">
            <div id="school-results" class="mt-2 space-y-1"></div>

            <div class="mt-3">
                <h4 class="text-sm font-medium">Écoles sélectionnées</h4>
                <div id="selected-schools" class="mt-2 space-y-2"></div>
            </div>

            <!-- Hidden payload with selected schools as JSON -->
            <input type="hidden" id="schools_json" name="schools_json" value="">
        </div>

        <button class="px-4 py-2 bg-blue-600 text-white rounded">Ajouter</button>
    </form>

    <script>
        (function(){
            const searchEl = document.getElementById('school-search');
            const resultsEl = document.getElementById('school-results');
            const selectedEl = document.getElementById('selected-schools');
            const hiddenInput = document.getElementById('schools_json');

            let selected = [];
            let timer = null;

            function renderSelected(){
                selectedEl.innerHTML = '';
                selected.forEach((s, idx) => {
                    const div = document.createElement('div');
                    div.className = 'flex items-center justify-between bg-gray-50 p-2 rounded';
                    div.innerHTML = `<div><div class="font-medium">${s.nom}</div><div class="text-sm text-gray-600">${s.adresse || ''}</div></div><button data-idx="${idx}" class="text-red-600">Retirer</button>`;
                    selectedEl.appendChild(div);
                });
                hiddenInput.value = JSON.stringify(selected);
            }

            resultsEl.addEventListener('click', function(e){
                if(e.target && e.target.matches('button[data-add]')){
                    const idx = e.target.getAttribute('data-add');
                    const payload = JSON.parse(e.target.getAttribute('data-payload'));
                    // avoid duplicates
                    if(!selected.find(s => s.recordid === payload.recordid)){
                        selected.push(payload);
                        renderSelected();
                        searchEl.value = '';
                        resultsEl.innerHTML = '';
                    }
                }
            });

            selectedEl.addEventListener('click', function(e){
                if(e.target && e.target.matches('button[data-idx]')){
                    const idx = parseInt(e.target.getAttribute('data-idx'));
                    selected.splice(idx,1);
                    renderSelected();
                }
            });

            searchEl.addEventListener('input', function(){
                clearTimeout(timer);
                const q = this.value.trim();
                if(q.length < 2){ resultsEl.innerHTML = ''; return; }
                timer = setTimeout(()=>{
                    fetch('/api/ecoles?search=' + encodeURIComponent(q))
                        .then(r => r.json())
                        .then(data => {
                            resultsEl.innerHTML = '';
                            if(!data.success || !data.data) return;
                            (data.data || []).slice(0,8).forEach(ecole => {
                                const btn = document.createElement('button');
                                btn.type = 'button';
                                btn.className = 'w-full text-left p-2 rounded hover:bg-gray-100';
                                btn.setAttribute('data-add', true);
                                btn.setAttribute('data-payload', JSON.stringify(ecole));
                                btn.innerHTML = `<div class="font-medium">${ecole.nom}</div><div class="text-sm text-gray-600">${ecole.adresse || ''}</div>`;
                                resultsEl.appendChild(btn);
                            });
                        });
                }, 300);
            });
        })();
    </script> 
</div>
@endsection
