<html>
    <head>
        <title>Selamat Datang</title>
    </head>
    <body>
        <?php 
        function coba($nilai) {
            $nilai = $nilai * 10;
            return $nilai;
        }
        $retval = coba(10);
        echo "Nilai yang dikembalikan adalah $retval";
        ?>
    </body>
</html>
