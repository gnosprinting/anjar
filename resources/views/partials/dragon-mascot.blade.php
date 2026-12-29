<div class="dragon-perch">
    <div class="dragon-bubble" id="dragon-bubble" role="status" aria-live="polite">
        <span class="dragon-bubble-text">Ready to build something epic?</span>
    </div>
    <button
        type="button"
        class="dragon-companion"
        aria-label="Maskot naga hitam-ungu interaktif — klik untuk menyemburkan energi"
        aria-describedby="dragon-bubble"
        title="Klik untuk mengaktifkan naga"
    >
        <svg class="dragon-svg" viewBox="0 0 260 245" width="168" height="158" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <defs>
                <linearGradient id="drg-obsidian" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#2a2242"/>
                    <stop offset="48%" stop-color="#141022"/>
                    <stop offset="100%" stop-color="#090711"/>
                </linearGradient>
                <linearGradient id="drg-wing-dark" x1="0%" y1="0%" x2="100%" y2="85%">
                    <stop offset="0%" stop-color="#2e244a"/>
                    <stop offset="55%" stop-color="#151026"/>
                    <stop offset="100%" stop-color="#0b0816"/>
                </linearGradient>
                <linearGradient id="drg-wing-back-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#22193a"/>
                    <stop offset="100%" stop-color="#0c0818"/>
                </linearGradient>
                <linearGradient id="drg-violet-glow" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#e9d5ff"/>
                    <stop offset="45%" stop-color="#a855f7"/>
                    <stop offset="100%" stop-color="#6d28d9"/>
                </linearGradient>
                <linearGradient id="drg-belly" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#dbd6ec"/>
                    <stop offset="55%" stop-color="#9e95bd"/>
                    <stop offset="100%" stop-color="#5d547c"/>
                </linearGradient>
                <radialGradient id="drg-arcane" cx="80%" cy="50%" r="75%">
                    <stop offset="0%" stop-color="#ffffff"/>
                    <stop offset="32%" stop-color="#e9d5ff"/>
                    <stop offset="68%" stop-color="#a855f7"/>
                    <stop offset="100%" stop-color="#5b21b6" stop-opacity="0"/>
                </radialGradient>
                <filter id="drg-soft-glow" x="-30%" y="-30%" width="160%" height="160%">
                    <feGaussianBlur stdDeviation="2.4" result="blur"/>
                    <feMerge>
                        <feMergeNode in="blur"/>
                        <feMergeNode in="SourceGraphic"/>
                    </feMerge>
                </filter>
            </defs>

            {{-- Floating violet mana motes --}}
            <g class="dragon-embers">
                <circle class="ember ember-1" cx="46" cy="58" r="2.2" fill="#d8b4fe"/>
                <circle class="ember ember-2" cx="210" cy="42" r="2.6" fill="#a855f7"/>
                <circle class="ember ember-3" cx="228" cy="128" r="2" fill="#c084fc"/>
                <circle class="ember ember-4" cx="88" cy="196" r="2" fill="#a855f7"/>
            </g>

            {{-- Whole dragon flight motion --}}
            <g class="dragon-flight">
                {{-- Far layered feathered wing (behind shoulders) --}}
                <g class="dragon-wing-back">
                    {{-- Upper back plumes --}}
                    <path d="M126 98 C108 72, 102 42, 118 16 C125 34, 134 52, 146 70 Z" fill="url(#drg-wing-back-grad)" stroke="#090711" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M118 22 C113 42, 118 58, 128 74 C122 56, 122 40, 122 28 Z" fill="url(#drg-violet-glow)" opacity="0.88"/>

                    <path d="M132 95 C124 62, 132 28, 152 10 C154 32, 156 54, 160 76 Z" fill="url(#drg-wing-back-grad)" stroke="#090711" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M150 18 C140 38, 139 58, 145 78 C144 58, 146 40, 152 26 Z" fill="url(#drg-violet-glow)" opacity="0.9"/>

                    <path d="M138 96 C144 64, 158 34, 182 18 C176 42, 170 66, 162 88 Z" fill="url(#drg-wing-back-grad)" stroke="#090711" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M177 24 C162 42, 154 60, 152 80 C159 62, 166 44, 176 32 Z" fill="url(#drg-violet-glow)" opacity="0.85"/>

                    <path d="M118 100 C98 86, 86 64, 92 40 C104 54, 115 70, 128 86 Z" fill="url(#drg-wing-back-grad)" stroke="#090711" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M95 48 C96 64, 104 76, 116 86 C106 74, 102 62, 99 53 Z" fill="url(#drg-violet-glow)" opacity="0.82"/>
                </g>

                {{-- Sinuous armored tail with signature double-crescent blade tip --}}
                <g class="dragon-tail">
                    {{-- Tail base body curve --}}
                    <path d="M142 164 C162 186, 148 214, 110 218 C74 222, 42 204, 34 176 C31 164, 38 152, 50 148 C43 158, 42 170, 48 180 C58 196, 84 202, 110 198 C132 194, 138 178, 128 164 Z" fill="url(#drg-obsidian)" stroke="#090711" stroke-width="2.2" stroke-linejoin="round"/>
                    {{-- Pale belly underside along tail --}}
                    <path d="M134 172 C142 186, 132 202, 106 206 C78 210, 52 198, 44 178 C54 192, 80 198, 108 195 C128 192, 134 182, 130 172 Z" fill="url(#drg-belly)" opacity="0.72"/>
                    {{-- Glowing violet tribal waves along tail --}}
                    <path d="M126 204 C114 214, 96 216, 84 210 C98 212, 112 208, 122 200 Z" fill="url(#drg-violet-glow)"/>
                    <path d="M74 210 C60 206, 48 196, 42 184 C52 194, 64 202, 76 205 Z" fill="url(#drg-violet-glow)"/>
                    <path d="M40 176 C36 166, 38 158, 45 152 C42 160, 42 168, 45 174 Z" fill="url(#drg-violet-glow)"/>
                    {{-- Iconic forked crescent tail blade --}}
                    <path d="M48 149 C40 140, 26 138, 16 146 C26 146, 34 150, 38 156 C30 158, 22 164, 18 174 C28 168, 38 162, 46 156 L54 152 Z" fill="url(#drg-obsidian)" stroke="#090711" stroke-width="1.8" stroke-linejoin="round"/>
                    <path d="M44 149 C36 143, 27 142, 21 146 C30 146, 37 150, 40 154 C34 157, 28 162, 24 168 C32 163, 39 158, 45 154 Z" fill="url(#drg-violet-glow)" opacity="0.9"/>
                </g>

                {{-- Dragon muscular body, limbs, armored neck, & signature Acnologia-style head --}}
                <g class="dragon-body">
                    {{-- Far hind leg --}}
                    <path d="M126 154 C112 166, 108 184, 118 202 L110 212 L118 210 L122 216 L128 208 L134 212 C130 194, 132 178, 142 166 Z" fill="#110d1e" stroke="#090711" stroke-width="2" stroke-linejoin="round"/>

                    {{-- Sculpted muscular torso & belly --}}
                    <path d="M96 92 C110 86, 134 90, 146 106 C154 122, 150 148, 142 168 C126 178, 108 172, 102 156 C98 140, 102 122, 92 108 Z" fill="url(#drg-obsidian)" stroke="#090711" stroke-width="2.2" stroke-linejoin="round"/>
                    {{-- Sculpted silver-lavender chest & ab plates --}}
                    <path d="M96 104 C106 98, 122 102, 128 114 C126 130, 126 150, 128 166 C114 168, 104 160, 102 146 C100 132, 104 120, 94 110 Z" fill="url(#drg-belly)"/>
                    {{-- Subtle ab plate grooves --}}
                    <path d="M104 122 Q115 125 125 122 M105 133 Q115 136 125 133 M106 144 Q116 147 125 144 M108 155 Q117 158 125 155" stroke="#534970" stroke-width="1.5" stroke-linecap="round" opacity="0.7"/>

                    {{-- Far clawed arm reaching forward --}}
                    <path d="M102 106 C86 112, 74 124, 70 138 L62 142 L70 144 L68 151 L76 146 L82 150 C84 136, 94 126, 108 118 Z" fill="#161128" stroke="#090711" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M88 118 C80 124, 76 130, 75 136 C80 130, 86 124, 94 120 Z" fill="url(#drg-violet-glow)" opacity="0.88"/>

                    {{-- Foreground bent hind leg with purple tribal swirl & claws --}}
                    <path d="M138 144 C156 150, 166 168, 160 190 C166 202, 174 214, 182 224 L172 226 L176 232 L166 226 L160 232 L156 222 C150 208, 144 194, 142 180 C134 172, 128 160, 132 148 Z" fill="url(#drg-obsidian)" stroke="#090711" stroke-width="2.2" stroke-linejoin="round"/>
                    <path d="M142 154 C154 158, 158 172, 152 184 C150 172, 146 164, 138 160 Z" fill="url(#drg-violet-glow)"/>
                    <path d="M154 192 C162 200, 168 210, 172 218 C164 210, 158 202, 152 195 Z" fill="url(#drg-violet-glow)" opacity="0.85"/>

                    {{-- Foreground muscular clawed arm with purple tribal rune --}}
                    <path d="M134 102 C150 104, 164 118, 164 136 C166 146, 162 156, 154 162 L148 158 L152 150 L144 156 L142 148 L150 142 C152 132, 146 122, 134 116 Z" fill="url(#drg-obsidian)" stroke="#090711" stroke-width="2.2" stroke-linejoin="round"/>
                    <path d="M140 108 C152 112, 158 122, 158 134 C154 124, 148 116, 138 112 Z" fill="url(#drg-violet-glow)"/>

                    {{-- Segmented armored neck --}}
                    <path d="M78 78 C92 72, 114 76, 128 92 C120 104, 102 106, 86 96 Z" fill="url(#drg-obsidian)" stroke="#090711" stroke-width="2.2" stroke-linejoin="round"/>
                    <path d="M84 89 C96 95, 108 98, 118 96 C108 103, 94 103, 82 95 Z" fill="url(#drg-belly)" opacity="0.82"/>
                    {{-- Neck purple dorsal crest markings --}}
                    <path d="M92 76 L98 82 L104 77 L110 84 L117 80 L122 88" stroke="url(#drg-violet-glow)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>

                    {{-- Twin swept-back blade ear crests --}}
                    <path d="M76 70 C84 56, 94 46, 106 42 C100 54, 94 64, 88 74 Z" fill="url(#drg-obsidian)" stroke="#090711" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M101 47 C92 54, 86 62, 82 70 C89 63, 95 56, 101 49 Z" fill="url(#drg-violet-glow)"/>
                    <path d="M82 76 C92 66, 104 58, 114 56 C106 66, 98 74, 88 80 Z" fill="url(#drg-obsidian)" stroke="#090711" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M109 60 C100 66, 93 72, 87 77 C95 72, 102 67, 109 62 Z" fill="url(#drg-violet-glow)" opacity="0.9"/>

                    {{-- Signature rounded obsidian head, snarling jaw & sharp chin barb --}}
                    <path d="M44 76 C44 64, 58 58, 76 62 C86 64, 92 72, 88 82 C82 88, 74 92, 66 94 L59 103 L58 93 C52 92, 48 89, 46 86 L56 84 L46 80 Z" fill="url(#drg-obsidian)" stroke="#090711" stroke-width="2.2" stroke-linejoin="round"/>
                    {{-- Lower jaw interior & crisp white fangs --}}
                    <path d="M48 81 L74 84 L62 92 L50 87 Z" fill="#2b143c"/>
                    <path d="M50 81 L52 85 L55 81.5 L57 85.5 L60 82 L62 86 L65 82.5 L67 86 L70 83" stroke="#f5f3ff" stroke-width="1.6" stroke-linejoin="round"/>
                    <path d="M54 88 L56 85 L59 89 L61 86 L64 89" stroke="#e9d5ff" stroke-width="1.4" stroke-linejoin="round"/>
                    {{-- Signature sharp violet-tinted chin spike --}}
                    <path d="M64 92 L59 102 L58 92 Z" fill="url(#drg-violet-glow)"/>

                    {{-- Signature glowing purple tribal flame across brow & cheek --}}
                    <path d="M50 72 C56 64, 68 63, 78 68 C70 67, 62 68, 56 73 Z" fill="url(#drg-violet-glow)"/>
                    <path d="M66 77 C73 74, 80 73, 86 76 C79 78, 73 79, 68 81 Z" fill="url(#drg-violet-glow)" opacity="0.9"/>

                    {{-- Iconic glowing white eye with soft violet halo --}}
                    <circle class="dragon-eye" cx="59" cy="74" r="3.6" fill="#ffffff" filter="url(#drg-soft-glow)"/>
                    <circle cx="59" cy="74" r="5" stroke="#c084fc" stroke-width="1.1" opacity="0.7"/>
                </g>

                {{-- Massive foreground layered feathered wing (signature tribal violet arcs!) --}}
                <g class="dragon-wing-front">
                    {{-- Wing leading shoulder ridge --}}
                    <path d="M134 94 C154 70, 174 42, 206 14 C198 38, 190 62, 178 82 Z" fill="url(#drg-wing-dark)" stroke="#090711" stroke-width="2.2" stroke-linejoin="round"/>
                    <path d="M200 22 C180 42, 166 64, 152 86 C168 68, 182 48, 198 30 Z" fill="url(#drg-violet-glow)"/>

                    {{-- Feather tier 1 (highest outer blade) --}}
                    <path d="M158 84 C180 54, 212 30, 244 20 C230 48, 208 72, 182 92 Z" fill="url(#drg-wing-dark)" stroke="#090711" stroke-width="2.2" stroke-linejoin="round"/>
                    <path d="M236 26 C210 38, 188 58, 172 80 C192 64, 212 46, 234 34 Z" fill="url(#drg-violet-glow)"/>

                    {{-- Feather tier 2 --}}
                    <path d="M162 94 C192 70, 224 54, 254 50 C234 74, 208 94, 178 106 Z" fill="url(#drg-wing-dark)" stroke="#090711" stroke-width="2.2" stroke-linejoin="round"/>
                    <path d="M245 55 C218 62, 194 76, 174 95 C198 84, 222 70, 242 62 Z" fill="url(#drg-violet-glow)"/>

                    {{-- Feather tier 3 --}}
                    <path d="M156 104 C188 88, 222 82, 250 84 C228 102, 200 116, 170 118 Z" fill="url(#drg-wing-dark)" stroke="#090711" stroke-width="2.2" stroke-linejoin="round"/>
                    <path d="M240 88 C214 90, 190 98, 168 110 C194 106, 218 98, 238 94 Z" fill="url(#drg-violet-glow)" opacity="0.95"/>

                    {{-- Feather tier 4 --}}
                    <path d="M150 112 C180 106, 212 106, 236 114 C212 126, 186 132, 160 126 Z" fill="url(#drg-wing-dark)" stroke="#090711" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M226 115 C202 114, 182 116, 162 122 C184 123, 206 122, 224 119 Z" fill="url(#drg-violet-glow)" opacity="0.9"/>

                    {{-- Feather tier 5 (lower covert plumes) --}}
                    <path d="M144 118 C168 122, 194 128, 212 138 C188 144, 164 142, 146 132 Z" fill="url(#drg-wing-dark)" stroke="#090711" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M202 136 C184 134, 168 130, 152 126 C168 134, 184 138, 200 139 Z" fill="url(#drg-violet-glow)" opacity="0.85"/>

                    {{-- Inner glowing tribal wing joint rune --}}
                    <path d="M138 94 C150 84, 166 78, 178 78 C168 88, 156 98, 144 104 Z" fill="url(#drg-violet-glow)" opacity="0.9"/>
                </g>

                {{-- Arcane black-violet dragon breath (on hover & roar click!) --}}
                <g class="dragon-flame" filter="url(#drg-soft-glow)">
                    <path d="M52 84 C36 74, 18 72, 2 78 C14 82, 14 88, 2 94 C18 100, 36 96, 52 88 Z" fill="url(#drg-arcane)"/>
                    <path d="M50 85 C38 80, 26 80, 12 85 C26 90, 38 90, 50 87 Z" fill="#ffffff" opacity="0.92"/>
                    <circle cx="14" cy="76" r="2.2" fill="#e9d5ff"/>
                    <circle cx="8" cy="94" r="1.8" fill="#c084fc"/>
                </g>
            </g>
        </svg>
        <span class="dragon-shadow" aria-hidden="true"></span>
    </button>
</div>
