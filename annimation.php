

<div  class="loader flex" >
     
     <div class="zoomer" ></div>
</div>


<script>
     const loader = document.querySelector('.loader');

     window.addEventListener('load', () =>{

         loader.classList.add('fondu-out');
     })
</script>

<style>
    .loader{
        width:100vw;
        height:100vh;
        position:fixed;
        top:50px;
        left:0;
        background:white;
        z-index:1000000000;      

    }
    .zoomer{
        border-radius:50%;
        z-index:2000;
        background:;
        animation: fed_int .7s infinite; 
        animation-delay:.3s;
        margin-top:-130px;
        z-index:1000000000;  
    }
    .fondu-out{
        display:none
    }

@keyframes fed_int {
    0% {
    width:50px;
    height:50px;
    background:rgb(20,20,50)
    }
    50% {
    width:70px;
    height:70px;
    }

    100% {
    width:50px;
    height:50px;


    }

}

  </style>