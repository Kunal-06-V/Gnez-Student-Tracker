    </main>
    <footer class="foot">
      <p>Simplifying student management with PHP & MySQL — fast, easy, and organized. Student DB</p>
    </footer>
  </div>

  <script>
    // ask before delete
    function confirmDelete(id){
      if(confirm("Delete this student?")) {
        window.location = 'delete.php?id=' + id;
      }
    }
  </script>
</body>
</html>
