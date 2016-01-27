<?php
if(!$_SERVER["QUERY_STRING"]) {
  header('Location: ./?Spiel.md');
  die();
}
?>

<meta charset="utf-8">

<?php
  include $_SERVER['DOCUMENT_ROOT'].'/defines.php';
  include $FILE_BASE.'/html/includes.html';
?>

<body>
</body>

<script>
  var mdfile = <?php
  $file_path = urldecode( $FILE_BASE.'/markup/'.$_SERVER["QUERY_STRING"] );

  $md_file = file_get_contents( $file_path );
  // glob("*.md")[0]
  echo json_encode($md_file);
  ?>

  var start = new Date()
  var parsed = adabruMarkup.parseAndPrint(mdfile)
  var end = new Date()
  console.log('markup parsetime: ', end-start)
  start = new Date()
  $('body').html( parsed )
  end = new Date()
  console.log('dom parsetime + script execution: ', end-start)
  // $('#big').html( markdown.toHTML(mdfile) )
</script>
