<?php // Report table shared by students and admin. Needs $list and $mine ?>
<div class="box table-responsive"><table class="table align-middle"><tr><th>Item</th><th>Type</th><th>Reporter</th><th>Date</th><th>Status</th><th>Actions</th></tr>
<?php foreach($list as $i):?><tr><td><a href="<?=$base?>item-details.php?id=<?=$i['id']?>"><?=e($i['title'])?></a></td><td><?=badge($i['type'])?></td><td><?=e($i['name'])?></td><td><?=e($i['item_date'])?></td><td><?=e($i['status'])?></td><td class="text-nowrap">
<?php if($mine)echo '<a class="btn btn-sm btn-outline-primary" href="edit-report.php?id='.$i['id'].'">Edit</a> ';
echo $i['status']==='Active'?act('returned',$i['id'],'Mark returned','success'):act('activate',$i['id'],'Reactivate','warning');echo act('delete',$i['id'],'Delete','danger');?></td></tr><?php endforeach;
if(!$list)echo '<tr><td colspan="6">No reports yet.</td></tr>';?></table></div>
