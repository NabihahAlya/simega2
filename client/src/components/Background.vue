<template>
  <div class="wave-background">
    <svg viewBox="0 0 390 844" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
      <g clip-path="url(#clip0_738_2239)">
        <path
          opacity="0.8"
          d="M-2.60449 300.356C69.7567 274.229 118.838 270.497 159.381 280.851C199.939 291.208 232.024 315.676 270.392 346.14C308.746 376.593 353.331 412.993 418.831 447.073C484.333 481.154 570.735 512.907 692.741 534.104C702.189 535.745 709.5 543.961 709.5 553.521V1066C709.5 1076.77 700.77 1085.5 690 1085.5H4C-6.76955 1085.5 -15.5 1076.77 -15.5 1066V318.563C-15.5 310.496 -10.2014 303.099 -2.60449 300.356Z"
          fill="#532E99"
          stroke="#EBE0FF"
        />
      </g>
      <defs>
        <clipPath id="clip0_738_2239">
          <rect width="390" height="844" fill="white" />
        </clipPath>
      </defs>
    </svg>
  </div>
</template>

<script></script>

<style scoped>
.wave-background {
  position: fixed;
  bottom: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  z-index: -1;
  overflow: hidden;
  background-color: #ebe0ff;
}

.wave-background svg {
  width: 100%;
  height: 100%;
  display: block;
}
</style>
