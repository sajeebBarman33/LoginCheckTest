
                    <table class="table table-bordered table-condensed">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>No Of Column</th>

                            </tr>
                        </thead>
                        <?php foreach ($content as $cnt): 
                            $cls='';
                            $stat='<h3 class="label label-success">Active</h3>';
                            if($cnt['valid']==0){
                                $cls='class="alert alert-danger"';
                            
                                $stat='Inactive';
                                $stat='<h3 class="label label-danger">Inactive</h3>';
                            }
                            ?>
                        <tr <?php echo $cls;?> >
                                <td nowrap>
                                    <a  href="content_edit_form?id=<?php echo $cnt['id']; ?>">Edit - <?php echo $cnt['id']; ?></a>
                                    <?php echo $stat;?>
                                </td>
                                <td>
                                    <?php echo $cnt['content_title']; ?>
                                </td>
                                <td>
                                    <?php echo $cnt['content_desc']; ?>
                                </td>
                                <td>
                                    <?php echo $cnt['column_no']; ?>
                                </td>
                            </tr>



                        <?php endforeach; ?>
                    </table>
