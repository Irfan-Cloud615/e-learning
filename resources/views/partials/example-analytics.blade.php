 <!-- Report Analytics (Spans 3 cols on Large, 2 cols on Tablet, stacks fully on Mobile) -->
 <div
     class="col-span-1 md:col-span-2 lg:col-span-3 bg-cardBg border border-borderLight rounded-2xl p-6 shadow-sm hover:shadow-md transition-all relative">
     <div class="flex items-center justify-between mb-8">
         <h2 class="text-base sm:text-lg font-bold tracking-tight text-textDark">Report Analytics</h2>
         <!-- Period selectors -->
         <div
             class="flex items-center bg-bgMain border border-borderLight rounded-xl p-1 select-none text-xs font-semibold text-textGray">
             <button class="px-3 py-1.5 rounded-lg bg-white text-textDark shadow-sm font-bold">Daily</button>
             <button class="px-3 py-1.5 rounded-lg hover:text-textDark transition-colors">Weekly</button>
             <button class="px-3 py-1.5 rounded-lg hover:text-textDark transition-colors">Monthly</button>
         </div>
     </div>

     <!-- Chart Block -->
     <div class="flex items-end justify-between h-56 relative px-4 pt-10">

         <!-- Tooltip pointing to Thursday -->
         <div
             class="absolute bottom-[160px] left-[52%] -translate-x-1/2 bg-textDark text-white text-[10px] font-bold py-1.5 px-3 rounded-lg shadow-xl z-20 flex items-center gap-1.5 select-none">
             <span>🔥</span>
             <span>8 Hours</span>
             <!-- Tooltip Arrow -->
             <div class="w-2 h-2 bg-textDark rotate-45 absolute -bottom-1 left-1/2 -translate-x-1/2">
             </div>
         </div>

         <!-- Y Axis Indicators -->
         <div
             class="absolute left-0 inset-y-0 flex flex-col justify-between text-[10px] font-medium text-textMuted pointer-events-none select-none">
             <span>24h</span>
             <span>16h</span>
             <span>8h</span>
             <span>4h</span>
             <span>0h</span>
         </div>

         <!-- Horizontal Grid Lines -->
         <div class="absolute left-8 right-0 top-[10%] border-t border-borderLight pointer-events-none">
         </div>
         <div class="absolute left-8 right-0 top-[32.5%] border-t border-borderLight pointer-events-none">
         </div>
         <div class="absolute left-8 right-0 top-[55%] border-t border-borderLight pointer-events-none">
         </div>
         <div class="absolute left-8 right-0 top-[77.5%] border-t border-borderLight pointer-events-none">
         </div>

         <!-- Monday -->
         <div class="flex flex-col items-center gap-2 w-10 sm:w-16 relative z-10">
             <div class="w-full sm:w-10 h-36 flex items-end">
                 <div class="w-full striped-bar rounded-t-lg border border-borderLight" style="height: 35%;"></div>
             </div>
             <span class="text-[10px] font-semibold text-textGray mt-1">Mon</span>
         </div>

         <!-- Tuesday -->
         <div class="flex flex-col items-center gap-2 w-10 sm:w-16 relative z-10">
             <div class="w-full sm:w-10 h-36 flex items-end">
                 <div class="w-full striped-bar rounded-t-lg border border-borderLight" style="height: 65%;"></div>
             </div>
             <span class="text-[10px] font-semibold text-textGray mt-1">Tues</span>
         </div>

         <!-- Wednesday -->
         <div class="flex flex-col items-center gap-2 w-10 sm:w-16 relative z-10">
             <div class="w-full sm:w-10 h-36 flex items-end">
                 <div class="w-full striped-bar rounded-t-lg border border-borderLight" style="height: 48%;"></div>
             </div>
             <span class="text-[10px] font-semibold text-textGray mt-1">Wed</span>
         </div>

         <!-- Thursday (Vibrant Purple highlighted active bar) -->
         <div class="flex flex-col items-center gap-2 w-10 sm:w-16 relative z-10">
             <div class="w-full sm:w-10 h-36 flex items-end">
                 <div class="w-full bg-[#8f6bfb] rounded-t-lg purple-glow border border-accentPurple/20"
                     style="height: 85%;"></div>
             </div>
             <span class="text-[10px] font-bold text-accentPurple mt-1">Thurs</span>
         </div>

         <!-- Friday -->
         <div class="flex flex-col items-center gap-2 w-10 sm:w-16 relative z-10">
             <div class="w-full sm:w-10 h-36 flex items-end">
                 <div class="w-full striped-bar rounded-t-lg border border-borderLight" style="height: 48%;"></div>
             </div>
             <span class="text-[10px] font-semibold text-textGray mt-1">Fri</span>
         </div>

         <!-- Saturday -->
         <div class="flex flex-col items-center gap-2 w-10 sm:w-16 relative z-10">
             <div class="w-full sm:w-10 h-36 flex items-end">
                 <div class="w-full striped-bar rounded-t-lg border border-borderLight" style="height: 38%;"></div>
             </div>
             <span class="text-[10px] font-semibold text-textGray mt-1">Sat</span>
         </div>

         <!-- Sunday -->
         <div class="flex flex-col items-center gap-2 w-10 sm:w-16 relative z-10">
             <div class="w-full sm:w-10 h-36 flex items-end">
                 <div class="w-full striped-bar rounded-t-lg border border-borderLight" style="height: 58%;"></div>
             </div>
             <span class="text-[10px] font-semibold text-textGray mt-1">Sun</span>
         </div>

     </div>
 </div>
