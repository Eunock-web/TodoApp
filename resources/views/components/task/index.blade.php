<x-layouts.header/>

<div class="bg-sky-950">
    <div class="flex flex-col justify-center items-center h-screen space-y-5">
        <div>
            <h1 class="text-white font-sans  font-bold text-6xl"> TODO </h1>
        </div>

        <div class="flex flex-row gap-2 w-[36%] items-center ">

            <button  class="btn bg-slate-900 w-full py-6 rounded-xl hover:cursor-pointer border border-slate-900 text-lg font-semibold text-white"> 
                Create a new todo 
            </button>
        </div>

        <div class="flex flex-col space-y-10 border border-slate-900 bg-slate-900 shadow-xl w-[37%] rounded-xl py-8 px-6">
            
            <div class="flex flex-row items-center gap-3 w-full">
                <input type="checkbox" name="checkbox1" id="checkbox1" class="w-5 h-5 cursor-pointer rounded-full" />
                <label for="checkbox1" class="text-white cursor-pointer flex-1">
                    Implement Laravel Livewire backend
                </label>
            </div>


            <div class="flex flex-row items-center gap-3 w-full">
                <input type="checkbox" name="checkbox2" id="checkbox2" class="w-5 h-5 cursor-pointer rounded-full" />
                <label for="checkbox2" class="text-white cursor-pointer flex-1">
                    Design responsive UI components
                </label>
            </div>


            <div class="flex flex-row items-center gap-3 w-full">
                <input type="checkbox" name="checkbox3" id="checkbox3" class="w-5 h-5 cursor-pointer rounded-full" />
                <label for="checkbox3" class="text-white cursor-pointer flex-1">
                    Write unit tests
                </label>
            </div>

            <div class="flex flex-row justify-between items-center pt-2">
                <div>
                    <p class="text-gray-300 text-sm"> 2 items left </p>
                </div>

                <div class="flex flex-row gap-4">
                    <button class="text-gray-300 hover:text-white text-sm hover:cursor-pointer"> All </button>
                    <button class="text-gray-300 hover:text-white text-sm hover:cursor-pointer"> Active </button>
                    <button class="text-gray-300 hover:text-white text-sm hover:cursor-pointer"> Completed </button>
                </div>

                <div>
                    <button class="text-gray-300 hover:text-white text-sm hover:cursor-pointer"> Clear completed </button>
                </div>
            </div>

        </div>

        <div>
            <p class="text-center text-gray-400 text-sm"> Drag and drop to reorder list </p>
        </div>
    </div>
</div>


<x-layouts.footer/>