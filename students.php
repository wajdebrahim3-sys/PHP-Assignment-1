<html>
   <head>
   <title>Assignment _ 1</title>
   </head>
   <body>
    <?php
     $stds= array(
      array("std_name"=>"Wajd","std_grade"=>"85","std_age"=>"22"),
      array("std_name"=>"Ali","std_grade"=>"50","std_age"=>"21"),
      array("std_name"=>"Nour","std_grade"=>"90","std_age"=>"18"),
      array("std_name"=>"Ahamed","std_grade"=>"78","std_age"=>"23"),
      array("std_name"=>"Marah","std_grade"=>"65","std_age"=>"19"),
      array("std_name"=>"Yousef","std_grade"=>"80","std_age"=>"20"),
    );
    
    function calculateStatus($grade){
      if($grade >= 90){
         return "ممتاز";
      }else if($grade >= 80){
         return "جيد جدا";
      }else if($grade >= 70){
         return "جيد";
      }else if($grade >= 60){
         return "مقبول";
      }else{
         return "راسب";
      }
      }

       // تعريف متغيرات الإحصائيات
       $totalGrade = 0;
       $maxGrade = 0;
       $minGrade = 100;
       $success_count = 0;
       $student_count = count($stds);
      ?>

        <table border = "2px">
      <tr>
         <td>Name</td>
         <td>Grade</td>
         <td>Age</td>
         <td>Status</td>
      </tr>
      <?php
      foreach($stds as $std){ 
         $currentGrade = $std["std_grade"];
         $totalGrade +=$currentGrade;
         if($currentGrade > $maxGrade){ $maxGrade = $currentGrade;}
         if($currentGrade < $minGrade){ $minGrade = $currentGrade;}
         if($currentGrade >=60){ $success_count++;}
         }

      ?>
        <?php 
     foreach($stds as $std){ ?>

      <tr>
         <td>
            <?php echo $std["std_name"] ?> 
         </td>
         <td> 
            <?php echo $std["std_grade"] ?>
         </td>
         <td> 
            <?php echo $std["std_age"] ?>
         </td>
         <td> 
            <?php echo calculateStatus($std["std_grade"]) ?>
         </td>
     </tr>
     <?php
    }
    ?>
    </table>
    <hr>
    <h3>إحصائيات الطلاب:</h3>
    <ul>
        <li> max_grade: <b><?php echo $maxGrade; ?></b></li>
        <li> min_grade: <b><?php echo $minGrade; ?></b></li>
        <li> total_marks: <b><?php echo ($totalGrade / $student_count); ?></b></li>
        <li> success_students: <b><?php echo $success_count; ?></b></li>
    </ul>

    </body>
</html>

