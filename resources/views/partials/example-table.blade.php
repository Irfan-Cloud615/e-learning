  <!-- Continue Watching Table (Spans all columns responsive) -->
  <div
      class="col-span-1 md:col-span-2 lg:col-span-4 bg-cardBg border border-borderLight rounded-2xl p-6 shadow-sm hover:shadow-md transition-all">
      <div class="flex items-center justify-between mb-6">
          <h2 class="text-base sm:text-lg font-bold tracking-tight text-textDark">Continue Watching</h2>
          <div class="flex items-center gap-2">
              <button
                  class="w-8 h-8 rounded-lg border border-borderLight flex items-center justify-center text-textGray hover:text-textDark hover:bg-bgMain transition-colors">
                  <i class="fa-solid fa-magnifying-glass text-xs"></i>
              </button>
              <button
                  class="w-8 h-8 rounded-lg border border-borderLight flex items-center justify-center text-textGray hover:text-textDark hover:bg-bgMain transition-colors">
                  <i class="fa-solid fa-sliders text-xs"></i>
              </button>
          </div>
      </div>

      <!-- Table Container with Horizontal Scroll Support on tiny screens -->
      <div class="overflow-x-auto select-text">
          <table class="w-full border-collapse text-left text-xs sm:text-sm">
              <thead>
                  <tr class="border-b border-borderLight text-[10px] font-bold uppercase tracking-wider text-textMuted">
                      <th class="py-3.5 pl-4 w-6"><input type="checkbox"
                              class="rounded border-borderLight text-accentPurple focus:ring-accentPurple pointer-events-none">
                      </th>
                      <th class="py-3.5 px-3">Id</th>
                      <th class="py-3.5 px-3">Subject</th>
                      <th class="py-3.5 px-3">Date</th>
                      <th class="py-3.5 px-3 w-48">Progress</th>
                      <th class="py-3.5 px-3">Assignee</th>
                      <th class="py-3.5 pr-4 text-right">View</th>
                  </tr>
              </thead>
              <tbody class="divide-y divide-borderLight text-textGray font-semibold">

                  <!-- Row 1 -->
                  <tr class="hover:bg-bgMain/30 transition-colors">
                      <td class="py-4 pl-4"><input type="checkbox"
                              class="rounded border-borderLight pointer-events-none"></td>
                      <td class="py-4 px-3 text-textDark font-bold">Eng 101</td>
                      <td class="py-4 px-3">English</td>
                      <td class="py-4 px-3 text-textMuted">June 15, 2024</td>
                      <td class="py-4 px-3">
                          <div class="flex items-center gap-3 w-40">
                              <div class="h-1.5 bg-bgMain rounded-full flex-1 overflow-hidden">
                                  <div class="h-full bg-accentPurple rounded-full" style="width: 60%;">
                                  </div>
                              </div>
                              <span class="text-[10px] font-bold text-textDark shrink-0">60%</span>
                          </div>
                      </td>
                      <td class="py-4 px-3">
                          <!-- Avatars stack -->
                          <div class="flex items-center -space-x-1.5 select-none">
                              <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=32"
                                  class="w-6 h-6 rounded-full border border-white object-cover">
                              <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=32"
                                  class="w-6 h-6 rounded-full border border-white object-cover">
                              <span
                                  class="w-6 h-6 rounded-full bg-bgMain border border-borderLight flex items-center justify-center text-[8px] font-extrabold text-accentPurple shrink-0">+1</span>
                          </div>
                      </td>
                      <td class="py-4 pr-4 text-right text-textMuted hover:text-textDark space-x-3 select-none">
                          <button class="hover:text-accentPurple"><i class="fa-regular fa-eye"></i></button>
                          <button class="hover:text-textDark"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                      </td>
                  </tr>

                  <!-- Row 2 -->
                  <tr class="hover:bg-bgMain/30 transition-colors">
                      <td class="py-4 pl-4"><input type="checkbox"
                              class="rounded border-borderLight pointer-events-none"></td>
                      <td class="py-4 px-3 text-textDark font-bold">PH 102</td>
                      <td class="py-4 px-3">Physics</td>
                      <td class="py-4 px-3 text-textMuted">July 01, 2024</td>
                      <td class="py-4 px-3">
                          <div class="flex items-center gap-3 w-40">
                              <div class="h-1.5 bg-bgMain rounded-full flex-1 overflow-hidden">
                                  <div class="h-full bg-accentPurple rounded-full" style="width: 75%;">
                                  </div>
                              </div>
                              <span class="text-[10px] font-bold text-textDark shrink-0">75%</span>
                          </div>
                      </td>
                      <td class="py-4 px-3">
                          <div class="flex items-center -space-x-1.5 select-none">
                              <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&q=80&w=32"
                                  class="w-6 h-6 rounded-full border border-white object-cover">
                              <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&q=80&w=32"
                                  class="w-6 h-6 rounded-full border border-white object-cover">
                              <span
                                  class="w-6 h-6 rounded-full bg-bgMain border border-borderLight flex items-center justify-center text-[8px] font-extrabold text-accentPurple shrink-0">+3</span>
                          </div>
                      </td>
                      <td class="py-4 pr-4 text-right text-textMuted hover:text-textDark space-x-3 select-none">
                          <button class="hover:text-accentPurple"><i class="fa-regular fa-eye"></i></button>
                          <button class="hover:text-textDark"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                      </td>
                  </tr>

                  <!-- Row 3 -->
                  <tr class="hover:bg-bgMain/30 transition-colors">
                      <td class="py-4 pl-4"><input type="checkbox"
                              class="rounded border-borderLight pointer-events-none"></td>
                      <td class="py-4 px-3 text-textDark font-bold">CH 201</td>
                      <td class="py-4 px-3">Chemistry</td>
                      <td class="py-4 px-3 text-textMuted">Aug 12, 2024</td>
                      <td class="py-4 px-3">
                          <div class="flex items-center gap-3 w-40">
                              <div class="h-1.5 bg-bgMain rounded-full flex-1 overflow-hidden">
                                  <div class="h-full bg-accentPurple rounded-full" style="width: 85%;">
                                  </div>
                              </div>
                              <span class="text-[10px] font-bold text-textDark shrink-0">85%</span>
                          </div>
                      </td>
                      <td class="py-4 px-3">
                          <div class="flex items-center -space-x-1.5 select-none">
                              <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&q=80&w=32"
                                  class="w-6 h-6 rounded-full border border-white object-cover">
                              <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&q=80&w=32"
                                  class="w-6 h-6 rounded-full border border-white object-cover">
                          </div>
                      </td>
                      <td class="py-4 pr-4 text-right text-textMuted hover:text-textDark space-x-3 select-none">
                          <button class="hover:text-accentPurple"><i class="fa-regular fa-eye"></i></button>
                          <button class="hover:text-textDark"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                      </td>
                  </tr>

                  <!-- Row 4 -->
                  <tr class="hover:bg-bgMain/30 transition-colors">
                      <td class="py-4 pl-4"><input type="checkbox"
                              class="rounded border-borderLight pointer-events-none"></td>
                      <td class="py-4 px-3 text-textDark font-bold">AR 402</td>
                      <td class="py-4 px-3">Biochemistry</td>
                      <td class="py-4 px-3 text-textMuted">Sept 22, 2024</td>
                      <td class="py-4 px-3">
                          <div class="flex items-center gap-3 w-40">
                              <div class="h-1.5 bg-bgMain rounded-full flex-1 overflow-hidden">
                                  <div class="h-full bg-accentPurple rounded-full" style="width: 60%;">
                                  </div>
                              </div>
                              <span class="text-[10px] font-bold text-textDark shrink-0">60%</span>
                          </div>
                      </td>
                      <td class="py-4 px-3">
                          <div class="flex items-center -space-x-1.5 select-none">
                              <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=32"
                                  class="w-6 h-6 rounded-full border border-white object-cover">
                              <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=32"
                                  class="w-6 h-6 rounded-full border border-white object-cover">
                              <span
                                  class="w-6 h-6 rounded-full bg-bgMain border border-borderLight flex items-center justify-center text-[8px] font-extrabold text-accentPurple shrink-0">+2</span>
                          </div>
                      </td>
                      <td class="py-4 pr-4 text-right text-textMuted hover:text-textDark space-x-3 select-none">
                          <button class="hover:text-accentPurple"><i class="fa-regular fa-eye"></i></button>
                          <button class="hover:text-textDark"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                      </td>
                  </tr>

                  <!-- Row 5 -->
                  <tr class="hover:bg-bgMain/30 transition-colors">
                      <td class="py-4 pl-4"><input type="checkbox"
                              class="rounded border-borderLight pointer-events-none"></td>
                      <td class="py-4 px-3 text-textDark font-bold">VR 204</td>
                      <td class="py-4 px-3">Astrochemistry</td>
                      <td class="py-4 px-3 text-textMuted">Oct 02, 2024</td>
                      <td class="py-4 px-3">
                          <div class="flex items-center gap-3 w-40">
                              <div class="h-1.5 bg-bgMain rounded-full flex-1 overflow-hidden">
                                  <div class="h-full bg-accentPurple rounded-full" style="width: 75%;">
                                  </div>
                              </div>
                              <span class="text-[10px] font-bold text-textDark shrink-0">75%</span>
                          </div>
                      </td>
                      <td class="py-4 px-3">
                          <div class="flex items-center -space-x-1.5 select-none">
                              <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&q=80&w=32"
                                  class="w-6 h-6 rounded-full border border-white object-cover">
                              <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&q=80&w=32"
                                  class="w-6 h-6 rounded-full border border-white object-cover">
                          </div>
                      </td>
                      <td class="py-4 pr-4 text-right text-textMuted hover:text-textDark space-x-3 select-none">
                          <button class="hover:text-accentPurple"><i class="fa-regular fa-eye"></i></button>
                          <button class="hover:text-textDark"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                      </td>
                  </tr>

                  <!-- Row 6 -->
                  <tr class="hover:bg-bgMain/30 transition-colors">
                      <td class="py-4 pl-4"><input type="checkbox"
                              class="rounded border-borderLight pointer-events-none"></td>
                      <td class="py-4 px-3 text-textDark font-bold">UX 301</td>
                      <td class="py-4 px-3">Geochemistry</td>
                      <td class="py-4 px-3 text-textMuted">Nov 18, 2024</td>
                      <td class="py-4 px-3">
                          <div class="flex items-center gap-3 w-40">
                              <div class="h-1.5 bg-bgMain rounded-full flex-1 overflow-hidden">
                                  <div class="h-full bg-accentPurple rounded-full" style="width: 85%;">
                                  </div>
                              </div>
                              <span class="text-[10px] font-bold text-textDark shrink-0">85%</span>
                          </div>
                      </td>
                      <td class="py-4 px-3">
                          <div class="flex items-center -space-x-1.5 select-none">
                              <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=32"
                                  class="w-6 h-6 rounded-full border border-white object-cover">
                              <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=32"
                                  class="w-6 h-6 rounded-full border border-white object-cover">
                              <span
                                  class="w-6 h-6 rounded-full bg-bgMain border border-borderLight flex items-center justify-center text-[8px] font-extrabold text-accentPurple shrink-0">+1</span>
                          </div>
                      </td>
                      <td class="py-4 pr-4 text-right text-textMuted hover:text-textDark space-x-3 select-none">
                          <button class="hover:text-accentPurple"><i class="fa-regular fa-eye"></i></button>
                          <button class="hover:text-textDark"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                      </td>
                  </tr>

              </tbody>
          </table>
      </div>
  </div>
