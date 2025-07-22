 // Desktop-toggle
      const toggleBtn = document.querySelector('.toggle-icon');
      const sidebar = document.querySelector('.side-bar-section');
      const dashboard = document.querySelector('.main-container');

      toggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('collapsed');
        dashboard.classList.toggle('collapsed');
      });

      
      // mobile toggle
      let mobileToggleBtn=document.querySelector('.mobile-toggle');
      mobileToggleBtn.addEventListener('click',()=>{
sidebar.classList.toggle('show');
      })


// x-icon
      let removeSideBar=document.querySelector('.x-icon');
      removeSideBar.addEventListener('click',()=>{
        sidebar.classList.remove('show');
      })


      // main
      let main=document.querySelector('main');
      main.addEventListener('click',()=>{
          sidebar.classList.remove('show');
      })
      
