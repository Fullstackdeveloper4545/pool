@extends('layouts.app')

@section('content')
<style>
    header, nav { display: none !important; }
</style>

<div class="flex h-screen bg-white text-gray-900" x-data="designer()">

    <!-- SIDEBAR -->
    <aside class="w-96 border-r border-gray-200 overflow-y-auto p-6 space-y-6 bg-white">

        <div>
            <h2 class="text-xl font-bold">Pool Designer</h2>
            <p class="text-sm text-gray-500">Customize your dream pool</p>
        </div>

        <!-- ACCORDION -->
        <template x-for="section in sections" :key="section.key">
            <div class="border-b border-gray-200 pb-2">

                <button @click="toggle(section.key)"
                        class="w-full flex justify-between items-center py-3 font-semibold">
                    <span x-text="section.label"></span>
                    <svg class="w-4 h-4 transition-transform"
                         :class="open === section.key && 'rotate-180'"
                         xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="m6 9 6 6 6-6"/>
                    </svg>
                </button>

                <div x-show="open === section.key" x-transition class="pt-4 space-y-4">

                    <!-- SHAPE & SIZE -->
                    <template x-if="section.key === 'shape'">
                        <div class="space-y-4">
                            <div>
                                <label class="text-sm font-medium">Shape</label>
                                <select x-model="form.shape" @change="save()"
                                        class="w-full mt-1 rounded-lg border-gray-300">
                                    <option>Rectangular</option>
                                    <option>Oval</option>
                                    <option>Freeform</option>
                                </select>
                            </div>

                            <template x-for="slider in sliders">
                                <div>
                                    <label class="text-sm font-medium"
                                           x-text="`${slider.label}: ${form[slider.key]}m`"></label>
                                    <input type="range"
                                           :min="slider.min"
                                           :max="slider.max"
                                           :step="slider.step || 1"
                                           x-model="form[slider.key]"
                                           @input="save()"
                                           class="w-full mt-2">
                                </div>
                            </template>
                        </div>
                    </template>

                    <!-- STYLE & COLORS -->
                    <template x-if="section.key === 'style'">
                        <div class="space-y-4">
                            <div>
                                <label class="text-sm font-medium">Pool Style</label>
                                <select x-model="form.pool_style" @change="save()"
                                        class="w-full mt-1 rounded-lg border-gray-300">
                                    <option>Modern</option>
                                    <option>Luxury</option>
                                    <option>Classic</option>
                                </select>
                            </div>

                            <div>
                                <label class="text-sm font-medium">Water Color</label>
                                <div class="flex gap-2 mt-2">
                                    <template x-for="c in colors.water">
                                        <button @click="form.water_color=c;save()"
                                                class="w-8 h-8 rounded-lg border-2 transition"
                                                :class="form.water_color===c ? 'ring-2 ring-cyan-400' : ''"
                                                :style="`background:${c}`"></button>
                                    </template>
                                </div>
                            </div>

                            <div>
                                <label class="text-sm font-medium">Tile Color</label>
                                <div class="flex gap-2 mt-2">
                                    <template x-for="c in colors.tile">
                                        <button @click="form.tile_color=c;save()"
                                                class="w-8 h-8 rounded-lg border-2 transition"
                                                :class="form.tile_color===c ? 'ring-2 ring-gray-600' : ''"
                                                :style="`background:${c}`"></button>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- FEATURES -->
                    <template x-if="section.key === 'features'">
                        <div class="space-y-3">
                            <template x-for="f in featureList">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium" x-text="f.label"></span>
                                    <button @click="form[f.key]=!form[f.key];save()"
                                            class="w-11 h-6 rounded-full transition"
                                            :class="form[f.key] ? 'bg-cyan-500' : 'bg-gray-300'">
                                        <span class="block w-5 h-5 bg-white rounded-full transition"
                                              :class="form[f.key] ? 'translate-x-5' : 'translate-x-1'"></span>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </template>

                    <!-- ENVIRONMENT -->
                    <template x-if="section.key === 'environment'">
                        <div class="space-y-4">
                            <div>
                                <label class="text-sm font-medium">Surrounding</label>
                                <select x-model="form.surrounding" @change="save()"
                                        class="w-full mt-1 rounded-lg border-gray-300">
                                    <option>Wooden Deck</option>
                                    <option>Grass</option>
                                    <option>Stone</option>
                                </select>
                            </div>

                            <div>
                                <label class="text-sm font-medium">Lighting</label>
                                <select x-model="form.lighting" @change="save()"
                                        class="w-full mt-1 rounded-lg border-gray-300">
                                    <option>Daylight</option>
                                    <option>Evening</option>
                                    <option>Night</option>
                                </select>
                            </div>
                        </div>
                    </template>

                </div>
            </div>
        </template>

        <!-- ACTIONS -->
        <div class="pt-6 space-y-3">

    <!-- Generate AI Render -->
    <button
        class="w-full h-11 rounded-lg bg-cyan-500 hover:bg-cyan-600 
               text-white font-semibold 
               flex items-center justify-center gap-2 transition">
        
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
             fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round"
             class="w-4 h-4">
            <path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/>
            <path d="M20 3v4"/>
            <path d="M22 5h-4"/>
            <path d="M4 17v2"/>
            <path d="M5 18H3"/>
        </svg>

        Generate AI Render
    </button>

    @guest
        <a href="{{ route('login') }}"
           class="block w-full h-11 leading-[44px] text-center
                  rounded-lg border border-gray-300
                  text-gray-700 font-medium hover:bg-gray-50 transition">
            Sign in to Save
        </a>
    @endguest

    <!-- Request Quote -->
    <button
        class="w-full h-11 rounded-lg border border-gray-300
               bg-white hover:bg-gray-50
               text-gray-800 font-medium
               flex items-center justify-center gap-2 transition">

        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
             fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round"
             class="w-4 h-4">
            <path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"/>
            <path d="m21.854 2.147-10.94 10.939"/>
        </svg>

        Request Quote
    </button>

</div>


    </aside>

    <!-- CANVAS -->
    <main class="flex-1 bg-gray-100"></main>

</div>

<script>
function designer(){
return{
open:'style',
sections:[
{key:'shape',label:'Shape & Size'},
{key:'style',label:'Style & Colors'},
{key:'features',label:'Features'},
{key:'environment',label:'Environment'}
],
sliders:[
{key:'length',label:'Length',min:5,max:25},
{key:'width',label:'Width',min:2,max:15},
{key:'depth',label:'Depth',min:1,max:3,step:0.5},
],
colors:{
water:['#0ea5e9','#06b6d4','#22d3ee','#14b8a6','#0891b2'],
tile:['#1e3a5f','#1e293b','#374151','#4a5568','#2d3748']
},
featureList:[
{key:'stairs',label:'Pool Stairs'},
{key:'lights',label:'LED Lighting'},
{key:'infinity',label:'Infinity Edge'},
{key:'tile_borders',label:'Tile Borders'},
{key:'fountain',label:'Water Fountain'},
{key:'jets',label:'Water Jets'},
],
form:@json($design),
toggle(k){this.open=this.open===k?null:k},
save(){
fetch('/designer/save',{
method:'POST',
headers:{
'Content-Type':'application/json',
'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content
},
body:JSON.stringify(this.form)
})
}
}
}
</script>
@endsection
