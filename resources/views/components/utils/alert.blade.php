<x-layouts.header/>

    <div class=" bg-sky-950 flex flex-col items-center justify-center h-screen  ">

        <div class="bg-slate-900 shadow-xl rounded-xl px-5 py-7 space-y-5 w-[35%]">

            <div class="flex flex-col items-center justify-center space-y-2">
                <x-bi-trash class="w-10 h-10 text-red-300 bg-red-500 rounded-full p-2" />
                <h1 class="text-white font-sans font-bold text-xl"> Delete Task </h1>
                <p class="text-gray-400 text-center "> Are you sure you want to permanently delete this task? This action cannot be undone.</p>
            </div>

            <hr class="border-gray-400"/>

            <div class="flex flex-col items-center justify-center">
                <p class="text-gray-400 text-center"> Finish the design proposal for the new project </p>
            </div>

            <hr class="border-gray-400" />

            <div class="flex flex-row space-x-2 justify-end">
                <button class="btn bg-slate-900 text-white rounded-xl border border-gray-300 hover:bg-slate-800"> Cancel </button>
                <button class="btn bg-red-500 text-white rounded-xl border border-red-500 hover:bg-red-600"> Delete </button>
            </div>
            
        </div>

    </div>
    
<x-layouts.footer/>
