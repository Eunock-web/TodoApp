
    <div class="flex flex-col items-center justify-center h-screen space-y-4">
        <div class="flex flex-row mr-[280px] gap-2">
            <x-eva-arrow-back-outline class="text-white w-6 h-6" />
            <p class="text-gray-400 font-light text-sm"> Back to list </p>
        </div>

        <div class="flex flex-col px-7 py-9 space-y-4 border border-sky-950 rounded-xl ">

            <div class="flex flex-col space-y-2 items-center">
                <h1 class="text-white font-bold text-2xl"> Create a New Task </h1>
                <p class="text-gray-400 font-light text-sm"> Fill in the details below to add a new item to your list. </p>
            </div>


            <form class="flex flex-col space-y-5" wire:submit.prevent="create" >
                <div class="flex flex-col space-y-2">
                    <label for="title" class="text-gray-400 text-sm font-semibold"> Task Title </label>
                    <x-utils.input type="text" name="title" id="title" placeholder="Mention a title" wire:model="form.title" />
                </div>
                @error('form.title') <span class="text-red-500 text-sm"> {{ $message }} </span> @enderror
            
                <div class="flex flex-col space-y-2">
                    <label for="description" class="text-gray-400 text-sm font-semibold"> Task Description </label>
                    <x-utils.input type="text" name="description" id="description" placeholder=" What do you need to do?" wire:model="form.description" />
                </div>
                @error('form.description') <span class="text-red-500 text-sm"> {{ $message }} </span> @enderror

                <div class="">
                    <button type="submit" class="bg-sky-950 text-white px-6 py-2 rounded-xl w-full"> Add Task </button>
                </div>
            </form>

        </div>
    </div>

