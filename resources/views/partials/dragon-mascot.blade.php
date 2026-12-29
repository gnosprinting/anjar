<div class="dragon-perch">
    <div class="dragon-bubble" id="dragon-bubble" role="status" aria-live="polite">
        <span class="dragon-bubble-text">Ready to build something epic?</span>
    </div>
    <button
        type="button"
        class="dragon-companion"
        aria-label="Maskot naga pixel interaktif — klik untuk menyemburkan api"
        aria-describedby="dragon-bubble"
        title="Klik untuk menyapa naga"
    >
        <svg class="dragon-svg" viewBox="0 0 42 36" width="112" height="96" shape-rendering="crispEdges" aria-hidden="true">
            {{-- Floating pixel embers --}}
            <g class="dragon-embers">
                <rect class="ember ember-1" x="8" y="8" width="1" height="1" fill="#ffe26a"/>
                <rect class="ember ember-2" x="28" y="6" width="1" height="1" fill="#ff7b29"/>
                <rect class="ember ember-3" x="34" y="16" width="1" height="1" fill="#ff4d2e"/>
            </g>

            {{-- Whole dragon flight group --}}
            <g class="dragon-flight">
                {{-- Far / back wing (behind shoulders, offset right for crisp silhouette) --}}
                <g class="dragon-wing-back">
                    <rect x="20" y="2" width="5" height="1" fill="#18121e"/>
                    <rect x="19" y="3" width="1" height="3" fill="#18121e"/>
                    <rect x="25" y="3" width="3" height="1" fill="#18121e"/>
                    <rect x="28" y="4" width="2" height="2" fill="#18121e"/>
                    <rect x="20" y="3" width="5" height="3" fill="#6e1526"/>
                    <rect x="21" y="4" width="7" height="4" fill="#7a182b"/>
                    <rect x="20" y="6" width="1" height="4" fill="#18121e"/>
                    <rect x="21" y="8" width="6" height="3" fill="#5c1220"/>
                    <rect x="28" y="6" width="1" height="3" fill="#18121e"/>
                </g>

                {{-- Articulated spiked dragon tail --}}
                <g class="dragon-tail">
                    {{-- Tail outline & core --}}
                    <rect x="23" y="21" width="4" height="1" fill="#18121e"/>
                    <rect x="27" y="22" width="4" height="1" fill="#18121e"/>
                    <rect x="31" y="21" width="3" height="1" fill="#18121e"/>
                    <rect x="34" y="19" width="2" height="1" fill="#18121e"/>
                    <rect x="36" y="18" width="2" height="1" fill="#18121e"/>
                    <rect x="38" y="19" width="1" height="2" fill="#18121e"/>
                    <rect x="36" y="21" width="2" height="1" fill="#18121e"/>
                    <rect x="34" y="22" width="2" height="1" fill="#18121e"/>
                    <rect x="31" y="24" width="3" height="1" fill="#18121e"/>
                    <rect x="27" y="25" width="4" height="1" fill="#18121e"/>
                    <rect x="23" y="25" width="4" height="1" fill="#18121e"/>
                    {{-- Tail crimson fill --}}
                    <rect x="23" y="22" width="4" height="3" fill="#8f182c"/>
                    <rect x="27" y="23" width="4" height="2" fill="#a81d31"/>
                    <rect x="31" y="22" width="3" height="2" fill="#a81d31"/>
                    <rect x="34" y="20" width="2" height="2" fill="#df3243"/>
                    {{-- Spade tip --}}
                    <rect x="36" y="19" width="2" height="2" fill="#df3243"/>
                    <rect x="37" y="20" width="1" height="1" fill="#ffe26a"/>
                    {{-- Dorsal gold spikes on tail --}}
                    <rect x="26" y="21" width="1" height="1" fill="#f2c66d"/>
                    <rect x="29" y="21" width="1" height="1" fill="#f2c66d"/>
                    <rect x="32" y="20" width="1" height="1" fill="#f2c66d"/>
                </g>

                {{-- Main body, legs, neck, head & horns --}}
                <g class="dragon-body">
                    {{-- Sweeping Kamish horns (pale bone/gold) --}}
                    <rect x="19" y="6" width="2" height="1" fill="#18121e"/>
                    <rect x="21" y="5" width="3" height="1" fill="#18121e"/>
                    <rect x="24" y="6" width="1" height="1" fill="#18121e"/>
                    <rect x="21" y="6" width="3" height="1" fill="#f5e6c8"/>
                    <rect x="19" y="7" width="3" height="1" fill="#f5e6c8"/>
                    <rect x="22" y="7" width="2" height="1" fill="#c9b492"/>
                    <rect x="18" y="8" width="3" height="1" fill="#c9b492"/>
                    <rect x="17" y="7" width="2" height="1" fill="#18121e"/>
                    {{-- Secondary lower horn --}}
                    <rect x="21" y="8" width="2" height="1" fill="#18121e"/>
                    <rect x="20" y="9" width="2" height="1" fill="#f5e6c8"/>

                    {{-- Head outline --}}
                    <rect x="12" y="8" width="6" height="1" fill="#18121e"/>
                    <rect x="10" y="9" width="2" height="1" fill="#18121e"/>
                    <rect x="7" y="10" width="3" height="1" fill="#18121e"/>
                    <rect x="6" y="11" width="1" height="3" fill="#18121e"/>
                    <rect x="7" y="14" width="2" height="1" fill="#18121e"/>
                    <rect x="9" y="15" width="5" height="1" fill="#18121e"/>
                    <rect x="19" y="10" width="1" height="4" fill="#18121e"/>

                    {{-- Head crimson armor fill --}}
                    <rect x="12" y="9" width="7" height="2" fill="#df3243"/>
                    <rect x="10" y="10" width="9" height="4" fill="#a81d31"/>
                    <rect x="7" y="11" width="4" height="3" fill="#a81d31"/>
                    <rect x="8" y="11" width="2" height="1" fill="#df3243"/>
                    {{-- Nostril & jaw fang --}}
                    <rect x="7" y="12" width="1" height="1" fill="#18121e"/>
                    <rect x="8" y="14" width="1" height="1" fill="#f5e6c8"/>
                    <rect x="9" y="14" width="5" height="1" fill="#5c1220"/>

                    {{-- Fierce glowing Kamish eye --}}
                    <rect x="11" y="10" width="3" height="1" fill="#18121e"/>
                    <rect x="11" y="11" width="3" height="2" fill="#18121e"/>
                    <rect class="dragon-eye" x="11" y="11" width="2" height="2" fill="#ffe26a"/>
                    <rect class="dragon-eye-pupil" x="11" y="11" width="1" height="1" fill="#ffffff"/>

                    {{-- Neck & Armored Torso outline --}}
                    <rect x="13" y="16" width="1" height="7" fill="#18121e"/>
                    <rect x="14" y="23" width="2" height="1" fill="#18121e"/>
                    <rect x="16" y="24" width="7" height="1" fill="#18121e"/>
                    <rect x="23" y="16" width="1" height="8" fill="#18121e"/>
                    <rect x="20" y="14" width="3" height="2" fill="#18121e"/>

                    {{-- Torso crimson fill + golden chest plates (seamless fill to y=24) --}}
                    <rect x="14" y="14" width="9" height="10" fill="#a81d31"/>
                    <rect x="15" y="15" width="5" height="2" fill="#df3243"/>
                    <rect x="20" y="16" width="3" height="8" fill="#7a1526"/>
                    {{-- Golden underbelly plates --}}
                    <rect x="14" y="17" width="3" height="1" fill="#f2c66d"/>
                    <rect x="14" y="18" width="3" height="1" fill="#d49a3a"/>
                    <rect x="14" y="19" width="3" height="1" fill="#f2c66d"/>
                    <rect x="14" y="20" width="3" height="1" fill="#d49a3a"/>
                    <rect x="15" y="21" width="3" height="2" fill="#f2c66d"/>
                    <rect x="16" y="23" width="3" height="1" fill="#d49a3a"/>
                    {{-- Dorsal neck/back gold ridge --}}
                    <rect x="21" y="14" width="1" height="1" fill="#f2c66d"/>
                    <rect x="22" y="16" width="1" height="1" fill="#f2c66d"/>

                    {{-- Tucked front & back clawed legs --}}
                    <rect x="12" y="20" width="2" height="3" fill="#5c1220"/>
                    <rect x="11" y="22" width="1" height="1" fill="#f5e6c8"/>
                    <rect x="12" y="23" width="1" height="1" fill="#f5e6c8"/>
                    <rect x="18" y="24" width="4" height="3" fill="#5c1220"/>
                    <rect x="17" y="25" width="1" height="2" fill="#18121e"/>
                    <rect x="22" y="24" width="1" height="3" fill="#18121e"/>
                    <rect x="18" y="27" width="4" height="1" fill="#18121e"/>
                    <rect x="18" y="26" width="1" height="1" fill="#f5e6c8"/>
                    <rect x="20" y="26" width="1" height="1" fill="#f5e6c8"/>
                </g>

                {{-- Foreground large articulated Kamish wing --}}
                <g class="dragon-wing-front">
                    {{-- Wing bone top arch --}}
                    <rect x="18" y="14" width="3" height="1" fill="#18121e"/>
                    <rect x="20" y="12" width="3" height="2" fill="#18121e"/>
                    <rect x="22" y="10" width="3" height="2" fill="#18121e"/>
                    <rect x="24" y="8" width="4" height="2" fill="#18121e"/>
                    <rect x="28" y="7" width="5" height="2" fill="#18121e"/>
                    <rect x="33" y="8" width="3" height="2" fill="#18121e"/>
                    <rect x="36" y="10" width="2" height="3" fill="#18121e"/>
                    {{-- Wing claw tip --}}
                    <rect x="28" y="6" width="1" height="1" fill="#f5e6c8"/>
                    {{-- Wing crimson arm highlight --}}
                    <rect x="20" y="13" width="3" height="1" fill="#df3243"/>
                    <rect x="22" y="11" width="3" height="1" fill="#df3243"/>
                    <rect x="25" y="9" width="4" height="1" fill="#df3243"/>
                    <rect x="29" y="8" width="5" height="1" fill="#df3243"/>
                    {{-- Wing membrane --}}
                    <rect x="21" y="14" width="15" height="2" fill="#8f1b30"/>
                    <rect x="23" y="12" width="13" height="2" fill="#a81d31"/>
                    <rect x="26" y="10" width="9" height="2" fill="#a81d31"/>
                    <rect x="29" y="9" width="5" height="1" fill="#a81d31"/>
                    <rect x="21" y="16" width="13" height="2" fill="#6e1526"/>
                    <rect x="24" y="18" width="8" height="1" fill="#6e1526"/>
                    {{-- Wing ribs & scalloped bottom outline --}}
                    <rect x="26" y="11" width="1" height="6" fill="#5c1220"/>
                    <rect x="31" y="10" width="1" height="7" fill="#5c1220"/>
                    <rect x="20" y="17" width="4" height="1" fill="#18121e"/>
                    <rect x="24" y="19" width="4" height="1" fill="#18121e"/>
                    <rect x="28" y="18" width="4" height="1" fill="#18121e"/>
                    <rect x="32" y="17" width="3" height="1" fill="#18121e"/>
                    <rect x="35" y="13" width="1" height="4" fill="#18121e"/>
                </g>

                {{-- Fiery breath (activates on hover & click roar!) --}}
                <g class="dragon-flame">
                    <rect x="4" y="13" width="2" height="2" fill="#ffe26a"/>
                    <rect x="2" y="12" width="3" height="4" fill="#ff7b29"/>
                    <rect x="1" y="13" width="2" height="2" fill="#ffe26a"/>
                    <rect x="0" y="12" width="2" height="1" fill="#ff3b1f"/>
                    <rect x="0" y="15" width="2" height="1" fill="#ff3b1f"/>
                    <rect x="3" y="11" width="2" height="1" fill="#ff3b1f"/>
                    <rect x="3" y="16" width="2" height="1" fill="#ff3b1f"/>
                </g>
            </g>
        </svg>
        <span class="dragon-shadow" aria-hidden="true"></span>
    </button>
</div>
