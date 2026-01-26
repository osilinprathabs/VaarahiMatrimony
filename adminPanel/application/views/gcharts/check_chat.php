<html>
    <head>
        <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
        <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.3/jquery.min.js"></script>
        <script type="text/javascript">
            // Load the Visualization API and the line package.
            google.charts.load('current', {'packages':['corechart']});
            // Set a callback to run when the Google Visualization API is loaded.
            google.charts.setOnLoadCallback(drawChart);
             
            function drawChart() {
                var data = new google.visualization.DataTable();
                // Add legends with data type
                data.addColumn('string', 'Year');
                data.addColumn('number', 'Sales');
 
               data.addRow(['2016', parseInt('1000')]);
               data.addRow(['2015', parseInt('880')]);
               data.addRow(['2014', parseInt('960')]);
               data.addRow(['2013', parseInt('660')]);
               data.addRow(['2012', parseInt('1120')]);
               data.addRow(['2011', parseInt('1500')]);
                
            }
       </script>
    </head>
</html>