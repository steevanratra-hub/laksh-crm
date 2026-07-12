<script>
(function(){
 var sidebar=document.getElementById('adminSidebar'),toggle=document.getElementById('sidebarToggle'),backdrop=document.getElementById('sidebarBackdrop');
 function closeSidebar(){if(sidebar)sidebar.classList.remove('open');if(backdrop)backdrop.classList.remove('show')}
 if(toggle&&sidebar){toggle.addEventListener('click',function(){sidebar.classList.toggle('open');if(backdrop)backdrop.classList.toggle('show')})}
 if(backdrop)backdrop.addEventListener('click',closeSidebar);
 var menu=document.getElementById('profileMenu'),button=document.getElementById('profileButton'),notificationMenu=document.getElementById('notificationMenu'),notificationButton=document.getElementById('notificationButton');
 if(button&&menu){button.addEventListener('click',function(e){e.stopPropagation();var open=menu.classList.toggle('open');button.setAttribute('aria-expanded',open?'true':'false')})}
 if(notificationButton&&notificationMenu){notificationButton.addEventListener('click',function(e){e.stopPropagation();var open=notificationMenu.classList.toggle('open');notificationButton.setAttribute('aria-expanded',open?'true':'false');if(menu){menu.classList.remove('open');button.setAttribute('aria-expanded','false')}})}
 document.addEventListener('click',function(){if(menu&&button){menu.classList.remove('open');button.setAttribute('aria-expanded','false')}if(notificationMenu&&notificationButton){notificationMenu.classList.remove('open');notificationButton.setAttribute('aria-expanded','false')}})
})();
</script>
</body>
</html>
