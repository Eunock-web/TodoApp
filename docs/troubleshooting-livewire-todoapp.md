## Problèmes rencontrés et solutions détaillées (TodoApp + Livewire)

Ce document retrace, dans l’ordre, les problèmes observés depuis le début de notre échange, leurs causes profondes, les corrections appliquées dans le projet, ainsi que des approches alternatives quand c’est pertinent. Les chemins de fichiers mentionnés utilisent la structure actuelle du projet.

---

### 1) Le formulaire soumet en GET au lieu d’être intercepté par Livewire

- **Symptômes**: Soumission native du formulaire en `GET /`, champs envoyés en querystring.
- **Causes probables**:
  - La vue affichée n’était pas montée comme composant Livewire, mais rendue comme une simple Blade view, donc les directives `wire:*` n’étaient pas actives.
  - Le formulaire n’avait pas d’attribut `method="POST"` (fallback navigateur = GET), et pas de `wire:submit.prevent`.
  - Le composant d’input n’acceptait pas les attributs supplémentaires (ex. `wire:model`) → les directives n’étaient pas présentes dans le DOM final.
- **Corrections appliquées**:
  - Route `/` mise à jour pour monter le composant Livewire directement:
    - `routes/web.php`: `Route::get('/', App\Livewire\Tasks::class)->name('tasks.index');`
  - Formulaire mis en `wire:submit.prevent="create"` pour empêcher la soumission native et laisser Livewire gérer l’action:
    - `resources/views/livewire/tasks.blade.php`: `<form ... wire:submit.prevent="create">`
  - Composant d’input corrigé pour fusionner/transmettre les attributs:
    - `resources/views/components/utils/input.blade.php`: utilisation de `{{ $attributes->merge([...]) }}`.
- **Approches alternatives**:
  - Laisser `method="POST"` pour un fallback progressif si JS est désactivé, mais s’assurer qu’une route POST dédiée existe (ex: `Route::post('/tasks', ...)`) et que le formulaire a un `action` conforme.
  - Utiliser `wire:click.prevent` sur un bouton pour piloter une méthode Livewire plutôt qu’un submit de formulaire (utile pour scénarios simples).

---

### 2) 405 Method Not Allowed (POST / non supporté)

- **Symptôme**: Erreur `MethodNotAllowedHttpException` avec “The POST method is not supported for route /”.
- **Cause**: Le navigateur postait sur `/` (soumission native), mais la route `/` était définie en GET uniquement et affichait une Blade view simple.
- **Correction appliquée**:
  - Montée du composant Livewire via `Route::get('/', Tasks::class)` afin que Livewire intercepte `wire:submit` et envoie la requête AJAX sur `/livewire/update` (et non POST `/`).
- **Approches alternatives**:
  - Si l’app a besoin d’un POST classique, ajouter `Route::post('/', ...)` ou définir `action` du formulaire vers une route POST (ex: `/tasks`) avec un contrôleur Laravel classique.

---

### 3) Livewire Missing Layout: `components.layouts.app`

- **Symptôme**: `MissingLayoutException - Livewire page component layout view not found: [components.layouts.app]`.
- **Cause**: Les “page components” Livewire attendent un layout Blade (par défaut `components.layouts.app`) introuvable.
- **Correction appliquée**:
  - Création du layout attendu:
    - `resources/views/components/layouts/app.blade.php` contenant:
      - `<x-layouts.header/>`, `{{ $slot }}`, `<x-layouts.footer/>`.
- **Approches alternatives**:
  - Définir un layout différent dans le composant Livewire via `protected string $layout = 'chemin.vers.layout';`
  - Utiliser la directive Blade `@extends`/`@section` si on ne souhaite pas un “page component” Livewire mais un composant “embed”.

---

### 4) Doublon de layout et “page blanche”

- **Symptôme**: Page blanche après corrections, rendu cassé.
- **Cause**: La vue Blade Livewire incluait déjà `header` et `footer` alors que le layout Livewire (`components.layouts.app`) les inclut aussi. Cela produisait une structure HTML imbriquée invalide.
- **Correction appliquée**:
  - Suppression de `<x-layouts.header/>` et `<x-layouts.footer/>` dans `resources/views/livewire/tasks.blade.php`. La vue contient désormais uniquement le contenu destiné au `{{ $slot }}`.
- **Approches alternatives**:
  - Si vous souhaitez utiliser la vue directement (hors page component), rendez la depuis un contrôleur, mais il ne faut pas déclarer de layout Livewire dans ce cas.

---

### 5) Livewire Assets (styles/scripts) mal placés

- **Symptômes**: Directives Livewire non actives, comportements JS inattendus.
- **Cause**: `@livewireStyles`/`@livewireScripts` mal positionnés (scripts dans le header, styles manquants, etc.).
- **Correction appliquée**:
  - `@livewireStyles` dans `resources/views/components/layouts/header.blade.php` (dans `<head>`), et `@livewireScripts` dans `resources/views/components/layouts/footer.blade.php` (juste avant `</body>`).
- **Alternative**:
  - Charger les assets via Vite ou stacks Blade (`@stack('scripts')`) si vous avez une structuration plus avancée.

---

### 6) Les `wire:model` ignorés par le composant d’input

- **Symptôme**: Les champs ne se lient pas au `Form` Livewire (pas de synchro).
- **Cause**: Le composant Blade `<x-utils.input>` n’affichait pas les attributs additionnels reçus (`wire:model`, `required`, etc.).
- **Correction appliquée**:
  - `resources/views/components/utils/input.blade.php`: utilisation de `{{ $attributes->merge(['class' => '...']) }}` pour propager `wire:*` et autres attributs.
- **Alternatives**:
  - Exposer explicitement certaines props et utiliser `->class([...])` pour merger des classes conditionnelles.

---

### 7) La validation n’empêchait pas la création (NOT NULL violé pour `title`)

- **Symptômes**:
  - `SQLSTATE[23000]: Integrity constraint violation: NOT NULL constraint failed: tasks.title`
  - Créations réussies même avec `title` vide.
- **Causes**:
  - Syntaxe des attributs `#[Validate(...)]` incorrecte dans `TaskForm`: les règles étaient passées en multiples arguments au lieu d’une chaîne `pipe`.
  - Affichage des erreurs avec de mauvaises clés (utilisant `@error('title')` au lieu de `@error('form.title')`).
- **Corrections appliquées**:
  - Normalisation des règles dans le Form (facultatif après la solution ci-dessous):
    - `#[Validate('required|string|max:255')]` et `#[Validate('required|string|min:20')]`.
  - Validation explicite et “sûre” dans la méthode du composant:
    - `app/Livewire/Tasks.php` → `$this->validate([ 'form.title' => 'required|string|max:255', 'form.description' => 'required|string|min:20', ... ])`.
  - Correction des clés d’erreurs dans la vue:
    - `@error('form.title')` et `@error('form.description')`.
- **Approches alternatives**:
  - Valider directement dans un contrôleur (si vous n’utilisez pas Livewire pour ce flux) via `request()->validate([...])`.
  - Utiliser un `FormRequest` dédié si la complexité des règles augmente.

---

### 8) Redirection après création sans message flash

- **Symptôme**: Après création, redirection “silencieuse” (pas de message), parfois comportement non fiable.
- **Cause**: `->with()` enchaîné sur `$this->redirect(...)` n’est pas transporté par Livewire comme attendu.
- **Correction appliquée**:
  - Using session flash + redirection standard:
    - `session()->flash('success', 'Task created successfully');`
    - `return redirect()->route('tasks.index');`
- **Approches alternatives**:
  - Éviter la redirection et montrer une notification Livewire (ex: événement + toast Alpine).
  - Utiliser la fonction `redirect()->with(...)` depuis une méthode non Livewire (contrôleur).

---

### 9) Données liées au `Form` Livewire

- **Symptôme**: Valeurs non transmises à `TaskForm`.
- **Cause**: `wire:model` sur des propriétés au mauvais endroit (ex: `wire:model="title"` au lieu de `wire:model="form.title"` quand on utilise un `Form`).
- **Correction appliquée**:
  - Dans `resources/views/livewire/tasks.blade.php`, les champs lient `form.title` et `form.description`.
- **Alternative**:
  - Ne pas utiliser de `Form` Livewire et lier directement `public string $title;` dans le composant (suffisant pour de petits formulaires).

---

### 10) Valeur par défaut pour `status`

- **Symptôme**: `status` vide se retrouvait enregistré vide.
- **Cause**: Utilisation de l’opérateur `??` qui ne couvre pas la chaîne vide.
- **Correction appliquée**:
  - `app/Livewire/Tasks.php`: `'status' => $this->form->status ?: 'a faire'`.
- **Alternative**:
  - Règle de validation `nullable|in:...` + `coalesce` côté DB, ou un mutator Eloquent pour fixer une valeur par défaut.

---

## Bonnes pratiques récapitulatives

- **Monter les composants Livewire via les routes** quand on veut une page Livewire complète.
- **Placer `@livewireStyles` dans le `<head>` et `@livewireScripts` avant `</body>`**.
- **Ne pas dupliquer les layouts**: la vue Livewire doit rendre uniquement le contenu du `slot`.
- **Toujours propager les attributs Blade** dans les composants réutilisables (`$attributes->merge([...])`).
- **Valider côté Livewire explicitement** (`$this->validate([...])`) si un doute existe sur la configuration des attributs `#[Validate]`.
- **Afficher les erreurs avec les bonnes clés** (si `Form` → `form.champ`).
- **Utiliser `session()->flash(...)` + `redirect()->route(...)`** pour transporter des messages après action Livewire.
- **Définir des valeurs par défaut** pour éviter les inserts invalides (opérateur `?:` pour couvrir les chaînes vides).

---

## Fichiers modifiés/ajoutés (liste utile)

- `routes/web.php` → montée du composant Livewire sur `/`.
- `app/Livewire/Tasks.php` → validation explicite, valeur par défaut `status`, redirection + flash.
- `app/Livewire/Forms/TaskForm.php` → corrections de la syntaxe des règles (optionnel après validation explicite).
- `resources/views/livewire/tasks.blade.php` → `wire:submit.prevent`, bindings `form.*`, erreurs `@error('form.*')`, suppression du header/footer.
- `resources/views/components/utils/input.blade.php` → propagation des attributs via `$attributes->merge`.
- `resources/views/components/layouts/header.blade.php` → `@livewireStyles`.
- `resources/views/components/layouts/footer.blade.php` → `@livewireScripts`.
- `resources/views/components/layouts/app.blade.php` → layout Livewire (slot entre header/footer).


