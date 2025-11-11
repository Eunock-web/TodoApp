<x-layouts.header/>
<div class="bg-sky-950  ">
    <div class="flex flex-col items-center justify-center h-screen space-y-4">
        <div class="flex flex-row mr-[280px] gap-2 hover:cursor-pointer">
            <x-eva-arrow-back-outline class="text-gray-400 font-semibold font-serif text-lg w-6 h-6" />
            <p class="text-gray-400 font-semibold font-serif text-lg"> Back to list </p>
        </div>

        <div class="flex flex-col px-7 py-12 space-y-4 bg-slate-900 border border-slate-900 shadow-2xl rounded-xl ">

            <div class="flex flex-col space-y-2 items-center">
                <h1 class="text-white font-sans font-bold text-2xl"> Update Task </h1>
                <p class="text-gray-400 font-serif text-lg"> Fill in the details below to update this item to your list. </p>
            </div>


            <form class="flex flex-col space-y-5" wire:submit.prevent="update" >
                <div class="flex flex-col space-y-2">
                    <label for="title" class="text-gray-500 text-lg text-semibold font-serif"> Task Title </label>
                    <x-utils.input type="text" name="title" id="title" placeholder="Mention a title" wire:model="form.title" class="text-white" />
                </div>
                @error('form.title') <span class="text-red-500 text-sm"> {{ $message }} </span> @enderror
            
                <div class="flex flex-col space-y-2">
                    <label for="description" class="text-gray-500 text-lg text-semibold font-serif"> Task Description </label>
                    <x-utils.input type="text" name="description" id="description" placeholder=" What do you need to do?" wire:model="form.description" />
                </div>
                @error('form.description') <span class="text-red-500 text-sm"> {{ $message }} </span> @enderror

                <div>
                    <label for="status" class="text-gray-500 text-lg text-semibold font-serif"> Task Status </label>
                    <select name="status" id="status" wire:model="form.status" class="w-full p-2 border border-gray-400 text-white rounded-md focus:ring-1 hover:ring-blue-500">
                        <option value="a faire" class="text-black"> A faire </option>
                        <option value="en cours" class="text-black"> En cours </option>
                        <option value="faite" class="text-black"> Faite </option>
                    </select>
                </div>
                @error('form.status') <span class="text-red-500 text-sm"> {{ $message }} </span> @enderror

                <div class="flex flex-row gap-2 justify-end ">
                    <button type="submit" class="btn btn-outline btn-error"> Cancel </button>

                    <button type="submit" class="btn bg-blue-500 text-white"> Update Task </button>
                </div>
            </form>

        </div>
    </div>
</div>

<x-layouts.footer/>
