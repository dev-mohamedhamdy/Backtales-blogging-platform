
function laravelNotify(type, title, message){
    
    const mainElement = document.getElementById('laravel-notify');
    if(mainElement != null){
        let ms_title = title;
        let ms_message = message;
        
        let ms_type = type;
        
        let svgElement = ms_type == 'success' ?
        `
        <div class="inline-flex items-center bg-gradient-to-r from-green-600 to-green-800 p-2 text-white text-sm rounded-full shrink-0">
          <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round"  d="M8.288 15.038a5.25 5.25 0 017.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 011.06 0z"> </path>
          </svg>
        </div>
        `:
        `
        <div class="inline-flex items-center bg-gradient-to-r from-red-600 to-red-800 p-2 text-white text-sm rounded-full shrink-0">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </div>
        `;
        
        const mainContent =`
        <div class="notify fixed inset-0 flex items-start justify-end px-4 py-6 pointer-events-none sm:p-6 sm:items-start sm:justify-end">
            <div
            x-data="{ show:  true  }"
            x-init="setTimeout(() =&gt; { show = true }, 750)"
            x-show="show"
            x-transition:enter="transform ease-out duration-300 transition"
            x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
            x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="pointer-events-auto max-w-sm w-full shadow-lg rounded-lg border-t-4 bg-white ${ms_type == 'success'? "border-green-600":"border-red-600"}" > 
            <div class="relative rounded-lg shadow-xs overflow-hidden">
                <div class="p-4">
                <div class="flex items-start">
                    ${svgElement}
                    <div class="ml-6 w-0 flex-1">
                        <p class="text-sm leading-5 font-medium capitalize text-slate-900" > ${ms_title} </p>
                        <p class="mt-1 text-sm leading-5 text-slate-500">${ms_message}</p>
                    </div>
                    <div class="ml-4 flex-shrink-0 flex">
                    <button
                        @click="show = false;"
                        class="inline-flex close-notify rounded-md text-slate-400 hover:text-slate-500 focus:outline-none"
                    >
                        <svg
                        class="h-5 w-5"
                        viewBox="0 0 20 20"
                        fill="currentColor"
                        aria-hidden="true"
                        >
                        <path
                            d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z"
                        ></path>
                        </svg>
                    </button>
                    </div>
                </div>
                </div>
            </div>
            </div>
        </div>

        <script>
            var notify = {
                timeout: "15000",
            }
        </script>
        `;
        mainElement.insertAdjacentHTML('afterbegin', mainContent);

        
        const hideTimeout = setTimeout(() => {
            $(".notify").fadeOut();
        }, Number(notify.timeout));
        
        $('.close-notify').on('click', function(){
            clearTimeout(hideTimeout);
        })
    }
}
