<?php
class UserModel extends CI_Model {

    var $details;

    /**
     * generate CSRF token
     * 
     * @author  Joe Sexton <joe@webtipblog.com>
     * @param   string $formName
     * @return  string  
     */
    function generateToken($formName) 
    {
        $secretKey = 'kkaonline@2021';
        if ( !session_id() ) {
            session_start();
        }
        $sessionId = session_id();
    
        return sha1( $formName.$sessionId.$secretKey );
    
    }
    function checkToken( $token, $formName ) {
        return $token === $this->generateToken($formName);
    }
	function validate_user( $email, $password ) {
		
        // cek ke table user
		$this->db->from('users');
		$this->db->where('email',$email );
		//$this->db->where('password', md5($password) );
		$login = $this->db->get()->result();
		
		if ( is_array($login) && count($login) == 1 ) {
			// cek pwd
			$this->details = $login[0];
			$pass_hash  = $this->details->password;
			// validasi password hash
			if (password_verify(TOKEN_KKAONLINE.$password, $pass_hash)) {
				$this->update_lastlogin($this->details->id);
				$this->session->set_userdata( array(
						'id'=>$this->details->id,
						'userName'=>$this->details->nohp,
						'fullName'=>$this->details->name,
						'isLoggedIn'=>true,
					)
				);
				return true;
			}else return false;
		} else{ 		
			// cek berdasarkan mp hp
			$this->db->from('users');
			$this->db->where('nohp',$email );
			$login = $this->db->get()->result();
			
						
			if ( is_array($login) && count($login) == 1 ) {
				// cek pwd
				$this->details = $login[0];
				$pass_hash  = $this->details->password;
				
				//echo 'pwd:'.$pass_hash.',password:'.$password.',ver:'.password_verify(TOKEN_KKAONLINE.$password, $pass_hash);
				
				// validasi password hash
				if (password_verify(TOKEN_KKAONLINE.$password, $pass_hash)) {
					$this->update_lastlogin($this->details->id);
					$this->session->set_userdata( array(
							'id'=>$this->details->id,
							'userName'=>$this->details->nohp,
							'fullName'=>$this->details->name,
							'isLoggedIn'=>true,
						)
					);
					return true;
				}else return false;
			}else
				return false;
		}
    }
	function validate_admin( $email, $password ) {
		
        // cek ke table user
		$this->db->from('admin');
		$this->db->where('username',$email );
		$this->db->where('password', md5($password) );
		$login = $this->db->get()->result();
		
		//var_dump($login);exit();
		if ( is_array($login) && count($login) == 1 ) {
			// cek pwd
			$this->details = $login[0];
			$this->session->set_userdata( array(
				'idAdmin'=>$this->details->hid,
				'userNameAdmin'=>$this->details->username,
				'fullNameAdmin'=>$this->details->fullname,
				'isLoggedInAdmin'=>true,
				'authAdmin'=>$this->details->auth,
				'province_id'=>$this->details->province_id
				)
			);
			return true;
		}else return false;
    }
    
    function set_session() {
        // session->set_userdata is a CodeIgniter function that
        // stores data in CodeIgniter's session storage.  Some of the values are built in
        // to CodeIgniter, others are added.  See CodeIgniter's documentation for details.
        $this->session->set_userdata( array(
                'id'=>$this->details->hid,
                'userName'=>$this->details->username,
                'leveluser'=>$this->details->level,
                'roleuser'=>$this->details->role,
                'isLoggedIn'=>true,
				'idBiro'=>$this->details->IdBiro
            )
        );
    }

    function fill_session_data($data){
      $data['email'] = $this->session->userdata('email');
      $data['firstName'] = $this->session->userdata('firstName');
      $data['lastName'] = $this->session->userdata('lastName');
      $data['name'] = $this->session->userdata('name');
      $data['avatar'] = $this->session->userdata('avatar');
      $data['tagline'] = $this->session->userdata('tagline');
      $data['teamId'] = $this->session->userdata('teamId');
      $data['isAdmin'] = $this->session->userdata('isAdmin');
      return $data;
    }

    function  create_new_user( $userData ) {
      $data['firstName'] = $userData['firstName'];
      $data['lastName'] = $userData['lastName'];
      $data['teamId'] = (int) $userData['teamId'];
      $data['isAdmin'] = (int) $userData['isAdmin'];
      $data['avatar'] = $this->getAvatar();
      $data['email'] = $userData['email'];
      $data['tagline'] = "Click here to edit tagline.";
      $data['password'] = sha1($userData['password1']);

      return $this->db->insert('user',$data);
    }

    public function update_lastlogout( $user_id) {
	  //$tglo=date("Y-m-d H:i:s");
      //$data = array('last_login_date '=>$tglo);
      //$result = $this->db->update('users', $data, array('username'=>$user_id));
	  $sql="DELETE FROM sessions WHERE Username='$user_id'";
	  $save=$this->db->query($sql);
	  
    }
	
	public function update_lastlogin($user_id) {
	  
	  $sql="UPDATE users SET last_login_date=NOW() WHERE id='$user_id'";
	  $save=$this->db->query($sql);
	  
    }

    private function getAvatar() {
      $avatar_names = array();

      foreach(glob('assets/img/avatars/*.png') as $avatar_filename){
        $avatar_filename =   str_replace("assets/img/avatars/","",$avatar_filename);
        array_push($avatar_names, str_replace(".png","",$avatar_filename));
      }

      return $avatar_names[array_rand($avatar_names)];
    }
}
